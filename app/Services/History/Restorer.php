<?php

namespace App\Services\History;

use App\Models\ActivityLog;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Media;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Models\TravelStyle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Builds the "restore this version" preview (side by side, with warnings) and applies it. Applying goes through the same clean-up
 * and limits as a normal save (ContentRules), writes through the models so the History records it as a new entry that can itself
 * be undone, and never crashes on a missing photo or a deleted related record: those become warnings and are left out.
 */
class Restorer
{
    /** Which stored snapshot of the entry to go back to: "before" (how it was before the change) or "after". */
    public function target(ActivityLog $log, string $which): ?array
    {
        $json = $which === 'before' ? $log->snapshot_before : $log->snapshot_after;

        return $json ? json_decode($json, true) : null;
    }

    public function canRestore(ActivityLog $log, string $which): bool
    {
        $target = $this->target($log, $which);

        return $log->subject_class && isset(Versions::ROOTS[$log->subject_class]) && $target && ! ($which === 'after' && ($target['trashed'] ?? false));
    }

    public function plan(ActivityLog $log, string $which): array
    {
        $class = $log->subject_class;
        $target = $this->target($log, $which) ?? [];
        $model = Versions::fresh($class, $log->subject_id);
        $current = $model ? Versions::snapshot($model) : null;
        $warnings = [];
        $rows = [];

        foreach (($target['attributes'] ?? []) as $field => $value) {
            $isSecret = Versions::isFingerprint($value) || preg_match(Versions::SECRET, $field);
            $now = $current['attributes'][$field] ?? null;
            $rows[$field] = [
                'label' => Str::headline($field), 'current' => $now, 'target' => $value, 'differs' => ($current === null) || $now != $value,
                'hidden' => $isSecret, 'locked' => in_array($field, ContentRules::locked($class), true),
            ];
        }
        foreach (array_diff(array_keys($current['attributes'] ?? []), array_keys($target['attributes'] ?? [])) as $field) {
            // a field that exists now but not in the old version is left as it is
        }

        $groups = [];
        foreach (Versions::groups($class) as $group => $label) {
            $now = $current['related'][$group] ?? [];
            $then = $target['related'][$group] ?? [];
            $groups[$group] = ['label' => $label, 'current' => $now, 'target' => $then, 'differs' => $current === null || $now != $then];
        }

        foreach ($this->problems($class, $target) as $problem) {
            $warnings[] = $problem;
        }
        if (! $model) {
            $warnings[] = 'This item no longer exists. Restoring will bring it back with the same address (URL) where possible.';
        } elseif (method_exists($model, 'trashed') && $model->trashed()) {
            $warnings[] = 'This item is in the Trash. Restoring takes it out of the Trash.';
        }

        return [
            'class' => $class, 'type' => Versions::label($class), 'target' => $target, 'current' => $current, 'exists' => (bool) $model,
            'rows' => $rows, 'groups' => $groups, 'warnings' => $warnings, 'slugConflict' => $this->slugConflict($class, $log->subject_id, $target['attributes']['slug'] ?? null),
        ];
    }

    /** Warnings about things the old version points at that are gone now. */
    private function problems(string $class, array $target): array
    {
        $out = [];
        foreach (($target['attributes'] ?? []) as $field => $value) {
            if (isset(ContentRules::FOREIGN[$field]) && $value && ! ContentRules::FOREIGN[$field]::find($value)) {
                $out[] = 'The '.strtolower(Str::headline(Str::beforeLast($field, '_id'))).' this version points at (#'.$value.') no longer exists. That field will be left as it is now.';
            }
        }
        foreach ($this->mediaPaths($target) as $path) {
            if ($this->mediaMissing($path)) {
                $out[] = 'The photo "'.$path.'" is no longer in the media library. It will be left out.';
            }
        }
        $related = $target['related'] ?? [];
        foreach (['travel_styles' => TravelStyle::class, 'featured_destinations' => Destination::class, 'featured_packages' => Package::class, 'packages' => Package::class] as $group => $model) {
            $missing = array_values(array_filter($related[$group] ?? [], fn ($id) => ! $model::whereKey($id)->exists()));
            if ($missing) {
                $out[] = count($missing).' related '.str_replace('_', ' ', $group).' (#'.implode(', #', array_slice($missing, 0, 5)).') no longer exist and will be left out.';
            }
        }

        return array_values(array_unique($out));
    }

    /** Every media path an old version uses. */
    private function mediaPaths(array $target): array
    {
        $paths = [];
        $a = $target['attributes'] ?? [];
        foreach (ContentRules::MEDIA as $f) {
            if (! empty($a[$f]) && is_string($a[$f])) {
                $paths[] = $a[$f];
            }
        }
        foreach ((array) ($a['highlights'] ?? []) as $h) {
            foreach (['image', 'image2'] as $k) {
                if (! empty($h[$k]) && is_string($h[$k])) {
                    $paths[] = $h[$k];
                }
            }
        }
        foreach ((array) ($a['itinerary'] ?? []) as $d) {
            foreach ((array) ($d['images'] ?? []) as $img) {
                if (is_string($img) && $img !== '') {
                    $paths[] = $img;
                }
            }
        }
        if (is_array($a['data'] ?? null) && ! empty($a['data']['hero_image']) && is_string($a['data']['hero_image'])) {
            $paths[] = $a['data']['hero_image'];
        }
        foreach ((array) ($target['related']['images'] ?? []) as $row) {
            if (! empty($row['path'])) {
                $paths[] = $row['path'];
            }
        }

        return array_values(array_unique($paths));
    }

    private function mediaMissing(string $path): bool
    {
        if (str_starts_with($path, 'http') || str_starts_with($path, '/') || str_starts_with($path, 'src:')) {
            return false; // not a library path
        }

        return ! Media::where('path', $path)->exists() && ! Storage::disk('public')->exists($path);
    }

    /** The slug of another item (live or in the Trash) that blocks the restored slug, or null. */
    public function slugConflict(string $class, mixed $id, ?string $slug): ?string
    {
        if (! $slug || ! in_array('slug', (new $class)->getFillable() ?: ['slug'], true) && ! \Schema::hasColumn((new $class)->getTable(), 'slug')) {
            return null;
        }
        $q = Versions::usesTrash($class) ? $class::withTrashed() : $class::query();

        return $q->where('slug', $slug)->where('id', '!=', $id)->exists() ? $slug : null;
    }

    /**
     * Restore the chosen fields and related groups of one version. Runs inside the request transaction (RecordVersions), so the
     * restore and its new History entry are saved together. Returns what was done.
     */
    public function apply(ActivityLog $log, string $which, array $fields, array $groups, ?string $newSlug = null): array
    {
        $plan = $this->plan($log, $which);
        $class = $plan['class'];
        $target = $plan['target'];
        $warnings = [];

        $fields = array_values(array_filter($fields, fn ($f) => isset($plan['rows'][$f]) && ! $plan['rows'][$f]['hidden'] && ! $plan['rows'][$f]['locked']));
        $groups = array_values(array_filter($groups, fn ($g) => isset($plan['groups'][$g])));
        $model = Versions::fresh($class, $log->subject_id);
        $recreate = $model === null;
        if ($recreate) {
            // a deleted item comes back whole
            $fields = array_values(array_filter(array_keys($plan['rows']), fn ($f) => ! $plan['rows'][$f]['hidden'] && ! $plan['rows'][$f]['locked']));
            $groups = array_keys($plan['groups']);
        }
        if (! $fields && ! $groups && ! ($model && method_exists($model, 'trashed') && $model->trashed())) {
            throw ValidationException::withMessages(['fields' => 'Tick at least one thing to restore.']);
        }

        $data = [];
        foreach ($fields as $field) {
            $value = $plan['rows'][$field]['target'];
            if (isset(ContentRules::FOREIGN[$field]) && $value && ! ContentRules::FOREIGN[$field]::find($value)) {
                $warnings[] = 'Left "'.Str::headline($field).'" as it is: the item it pointed at no longer exists.';

                continue;
            }
            $data[$field] = $value;
        }
        $data = $this->dropMissingMedia($data, $warnings);

        // slug conflict: ask for a new address instead of overwriting or failing
        if (array_key_exists('slug', $data) && $this->slugConflict($class, $log->subject_id, $data['slug'])) {
            $new = Str::slug((string) $newSlug);
            if ($new === '' || $this->slugConflict($class, $log->subject_id, $new)) {
                throw ValidationException::withMessages(['slug' => 'Another item already uses the address "'.$data['slug'].'". Type a new address (slug) for this one.'.($new !== '' ? ' "'.$new.'" is taken too.' : '')]);
            }
            $data['slug'] = $new;
        }

        $data = ContentRules::prepare($class, $data);

        if ($recreate) {
            $model = new $class;
            $model->id = $log->subject_id;
        }
        app(VersionContext::class)->watch($model);

        $model->forceFill($data);
        if ($model->isDirty() || ! $model->exists) {
            $model->save();
        }
        if (method_exists($model, 'trashed') && $model->trashed()) {
            $model->restore();
        }

        foreach ($groups as $group) {
            $this->restoreGroup($model, $group, $target['related'][$group] ?? [], $warnings);
        }

        app(VersionContext::class)->markRestore($model, $log->id);
        $after = Versions::snapshot(Versions::fresh($class, $model->getKey()));

        return ['changed' => Versions::hash($plan['current']) !== Versions::hash($after), 'warnings' => array_values(array_unique(array_merge($plan['warnings'], $warnings))), 'model' => $model];
    }

    private function dropMissingMedia(array $data, array &$warnings): array
    {
        foreach (ContentRules::MEDIA as $f) {
            if (! empty($data[$f]) && is_string($data[$f]) && $this->mediaMissing($data[$f])) {
                $warnings[] = 'Left out the missing photo "'.$data[$f].'" ('.Str::headline($f).').';
                $data[$f] = null;
            }
        }
        foreach (['highlights' => ['image', 'image2']] as $key => $subs) {
            if (is_array($data[$key] ?? null)) {
                foreach ($data[$key] as $i => $row) {
                    foreach ($subs as $s) {
                        if (! empty($row[$s]) && $this->mediaMissing($row[$s])) {
                            $warnings[] = 'Left out the missing photo "'.$row[$s].'" in a highlight.';
                            $data[$key][$i][$s] = null;
                        }
                    }
                }
            }
        }
        if (is_array($data['itinerary'] ?? null)) {
            foreach ($data['itinerary'] as $i => $day) {
                if (is_array($day['images'] ?? null)) {
                    $keep = array_values(array_filter($day['images'], fn ($p) => ! (is_string($p) && $this->mediaMissing($p))));
                    if (count($keep) !== count($day['images'])) {
                        $warnings[] = 'Left out a missing photo on itinerary day '.($i + 1).'.';
                    }
                    $data['itinerary'][$i]['images'] = $keep;
                }
            }
        }

        return $data;
    }

    private function restoreGroup(Model $model, string $group, array $rows, array &$warnings): void
    {
        $id = $model->getKey();
        switch ($group) {
            case 'images':
                PackageImage::where('package_id', $id)->delete();
                foreach ($rows as $r) {
                    if (empty($r['path']) || $this->mediaMissing($r['path'])) {
                        $warnings[] = 'Left out the missing gallery photo "'.($r['path'] ?? '').'".';

                        continue;
                    }
                    PackageImage::create(['package_id' => $id, 'path' => $r['path'], 'alt' => Str::limit((string) ($r['alt'] ?? ''), 200, ''), 'sort' => (int) ($r['sort'] ?? 0)]);
                }
                break;
            case 'faqs':
                Faq::where('package_id', $id)->forceDelete();
                foreach ($rows as $r) {
                    Validator::make($r, ['question' => ['required', 'string', 'max:250'], 'answer' => ['required', 'string', 'max:3000']])->validate();
                    Faq::create(['package_id' => $id, 'question' => $r['question'], 'answer' => $r['answer'], 'sort' => (int) ($r['sort'] ?? 0), 'is_active' => (bool) ($r['is_active'] ?? true)]);
                }
                break;
            case 'travel_styles':
                $model->travelStyles()->sync(TravelStyle::whereIn('id', $rows)->pluck('id')->all());
                break;
            case 'featured_destinations':
                $model->featuredDestinations()->sync(array_values(array_diff(Destination::whereIn('id', $rows)->pluck('id')->all(), [(int) $model->destination_id])));
                break;
            case 'featured_packages':
                $own = Package::where('destination_id', $id)->pluck('id')->all();
                $model->featuredPackages()->sync(array_values(array_diff(Package::whereIn('id', $rows)->pluck('id')->all(), $own)));
                break;
            case 'packages':
                $model->packages()->sync(Package::whereIn('id', $rows)->pluck('id')->all());
                break;
            case 'options':
                $keep = [];
                foreach ($rows as $r) {
                    Validator::make($r, ['label' => ['required', 'string', 'max:80'], 'icon' => ['nullable', 'string', 'max:255']])->validate();
                    $attrs = ['label' => $r['label'], 'icon' => $r['icon'] ?? null, 'sort' => (int) ($r['sort'] ?? 0), 'is_active' => (bool) ($r['is_active'] ?? true)];
                    $opt = QuizOption::where('quiz_step_id', $id)->find($r['id'] ?? 0);
                    if ($opt) {
                        $opt->update($attrs);
                    } else {
                        // keep the old id when it is free, so earlier enquiries still point at the same answer
                        $free = ! empty($r['id']) && ! QuizOption::whereKey($r['id'])->exists();
                        $opt = QuizOption::create($attrs + ['quiz_step_id' => $id] + ($free ? ['id' => $r['id']] : []));
                    }
                    $keep[] = $opt->id;
                }
                QuizOption::where('quiz_step_id', $id)->whereNotIn('id', $keep)->delete();
                break;
        }
    }
}
