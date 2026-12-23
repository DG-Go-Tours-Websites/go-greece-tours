<?php

namespace App\Services\History;

use App\Models\CodeSnippet;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\Page;
use App\Models\Post;
use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Models\TravelStyle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

/**
 * Which admin-managed items are "versioned" (full before/after snapshots, restore, Trash), how a snapshot is built and which
 * related data travels with an item. Enquiries, settings, admin users, passkeys and media are NOT versioned on purpose.
 */
class Versions
{
    /** root class => label shown in History/Trash */
    public const ROOTS = [
        Package::class => 'Package', TourType::class => 'Tour type', Destination::class => 'Destination', TravelStyle::class => 'Travel style',
        Page::class => 'Page', Post::class => 'Travel guide', Testimonial::class => 'Testimonial', Faq::class => 'FAQ',
        TeamMember::class => 'Team member', QuizStep::class => 'Hero quiz step', CodeSnippet::class => 'Header & Footer code',
    ];

    /** Fields never kept in a snapshot (they are bookkeeping, not content). */
    public const SKIP = ['id', 'created_at', 'updated_at', 'deleted_at'];

    /** Anything matching this is a secret: it is never stored, only a short keyed fingerprint so "changed (value hidden)" can be shown. */
    public const SECRET = '/password|token|secret|_enc$|webhook|api_?key|recaptcha|2fa|two_factor/i';

    public static function isRoot(Model|string $m): bool
    {
        $class = is_string($m) ? $m : $m::class;

        return isset(self::ROOTS[$class]) && ! ($class === Faq::class && ! is_string($m) && $m->package_id);
    }

    public static function usesTrash(Model|string $m): bool
    {
        return in_array(SoftDeletes::class, class_uses_recursive(is_string($m) ? $m : $m::class), true);
    }

    /** The versioned item a model belongs to: itself, or its parent (gallery image / package FAQ -> package, quiz option -> step). */
    public static function rootOf(Model $m): ?Model
    {
        if ($m instanceof PackageImage) {
            return $m->package_id ? Package::withTrashed()->find($m->package_id) : null;
        }
        if ($m instanceof Faq && $m->package_id) {
            return Package::withTrashed()->find($m->package_id);
        }
        if ($m instanceof QuizOption) {
            return $m->quiz_step_id ? QuizStep::withTrashed()->find($m->quiz_step_id) : null;
        }

        return isset(self::ROOTS[$m::class]) ? $m : null;
    }

    public static function key(Model $m): string
    {
        return $m::class.':'.$m->getKey();
    }

    public static function label(string $class): string
    {
        return self::ROOTS[$class] ?? class_basename($class);
    }

    public static function fresh(string $class, mixed $id): ?Model
    {
        return self::usesTrash($class) ? $class::withTrashed()->find($id) : $class::find($id);
    }

    /** The full state of one item: its own fields plus the related data, ready to be stored as JSON and compared. */
    public static function snapshot(Model $m): array
    {
        $attributes = [];
        foreach (array_keys($m->getAttributes()) as $field) {
            if (in_array($field, self::SKIP, true)) {
                continue;
            }
            $value = $m->getAttribute($field);
            if ($value instanceof \DateTimeInterface) {
                $value = $value->format('Y-m-d H:i:s');
            }
            $attributes[$field] = preg_match(self::SECRET, $field) ? self::fingerprint($value) : $value;
        }
        ksort($attributes);

        return [
            'v' => 1,
            'class' => $m::class,
            'id' => $m->getKey(),
            'trashed' => self::usesTrash($m) && method_exists($m, 'trashed') && $m->trashed(),
            'attributes' => $attributes,
            'related' => self::related($m),
        ];
    }

    private static function fingerprint(mixed $value): ?string
    {
        return $value === null || $value === '' ? null : '__secret:'.substr(hash_hmac('sha256', (string) json_encode($value), (string) config('app.key')), 0, 12);
    }

    public static function isFingerprint(mixed $v): bool
    {
        return is_string($v) && str_starts_with($v, '__secret:');
    }

    /** Related data that is part of the item: [group => rows or ids]. */
    public static function related(Model $m): array
    {
        $id = $m->getKey();

        return match (true) {
            $m instanceof Package => [
                'images' => PackageImage::where('package_id', $id)->orderBy('sort')->orderBy('id')->get(['path', 'alt', 'sort'])->map->only(['path', 'alt', 'sort'])->all(),
                'faqs' => Faq::where('package_id', $id)->orderBy('sort')->orderBy('id')->get(['question', 'answer', 'sort', 'is_active'])->map->only(['question', 'answer', 'sort', 'is_active'])->all(),
                'travel_styles' => self::ids('package_travel_style', 'package_id', $id, 'travel_style_id'),
                'featured_destinations' => self::ids('destination_package', 'package_id', $id, 'destination_id'),
            ],
            $m instanceof Destination => ['featured_packages' => self::ids('destination_package', 'destination_id', $id, 'package_id')],
            $m instanceof TravelStyle => ['packages' => self::ids('package_travel_style', 'travel_style_id', $id, 'package_id')],
            $m instanceof QuizStep => ['options' => QuizOption::where('quiz_step_id', $id)->orderBy('sort')->orderBy('id')->get(['id', 'label', 'icon', 'sort', 'is_active'])->map->only(['id', 'label', 'icon', 'sort', 'is_active'])->all()],
            default => [],
        };
    }

    /** Names of the related groups for a class (used by the restore screen). */
    public static function groups(string $class): array
    {
        return match ($class) {
            Package::class => ['images' => 'Gallery photos', 'faqs' => 'Package FAQs', 'travel_styles' => 'Travel styles', 'featured_destinations' => 'Also featured on destinations'],
            Destination::class => ['featured_packages' => 'Extra packages featured on this destination'],
            TravelStyle::class => ['packages' => 'Packages with this travel style'],
            QuizStep::class => ['options' => 'Answer options'],
            default => [],
        };
    }

    private static function ids(string $table, string $where, mixed $id, string $pick): array
    {
        return DB::table($table)->where($where, $id)->orderBy($pick)->pluck($pick)->map(fn ($v) => (int) $v)->all();
    }

    /** One short line for the History list. */
    public static function label_of(Model $m): string
    {
        foreach (['title', 'name', 'question', 'key'] as $f) {
            if (filled($m->getAttribute($f)) && is_scalar($m->getAttribute($f))) {
                return (string) $m->getAttribute($f);
            }
        }

        return '#'.$m->getKey();
    }

    /** Canonical JSON used to decide "did anything change". */
    public static function hash(?array $snapshot): ?string
    {
        return $snapshot === null ? null : md5(json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
    }

    /** Field-level differences between two snapshots: [field => [old, new]] (groups are listed as "Gallery photos" etc.). */
    public static function diff(?array $before, ?array $after): array
    {
        $out = [];
        $b = $before['attributes'] ?? [];
        $a = $after['attributes'] ?? [];
        foreach (array_unique(array_merge(array_keys($b), array_keys($a))) as $field) {
            $old = $b[$field] ?? null;
            $new = $a[$field] ?? null;
            if ($old == $new) {
                continue;
            }
            $out[$field] = [$old, $new];
        }
        foreach (array_unique(array_merge(array_keys($before['related'] ?? []), array_keys($after['related'] ?? []))) as $group) {
            $old = $before['related'][$group] ?? [];
            $new = $after['related'][$group] ?? [];
            if ($old != $new) {
                $out['related.'.$group] = [$old, $new];
            }
        }
        if (($before['trashed'] ?? false) !== ($after['trashed'] ?? false) && $before && $after) {
            $out['trashed'] = [$before['trashed'] ?? false, $after['trashed'] ?? false];
        }

        return $out;
    }
}
