<?php

namespace App\Services\History;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Lives for one admin request that changes data. It remembers the "before" snapshot of every versioned item the request touches
 * and, when the request has finished (still inside the database transaction), saves a before/after history entry for each item
 * that really changed. Because it runs in the same transaction, a failed save never leaves a history line and a history failure
 * never leaves an unrecorded change.
 */
class VersionContext
{
    public bool $active = false;

    /** key => snapshot before the request (null = did not exist) */
    private array $before = [];

    /** key => [class, id] of every item the request touched */
    private array $touched = [];

    /** key => history entry id this change is a restore of */
    private array $restoredFrom = [];

    public function begin(): void
    {
        $this->active = true;
        $this->before = $this->touched = $this->restoredFrom = [];
    }

    public function end(): void
    {
        $this->active = false;
        $this->before = $this->touched = $this->restoredFrom = [];
    }

    /** Remember an item as it is now (call BEFORE it is changed). Only the first call counts. */
    public function watch(Model $root): void
    {
        $key = Versions::key($root);
        $this->touched[$key] = [$root::class, $root->getKey()];
        if (array_key_exists($key, $this->before)) {
            return;
        }
        $fresh = $root->exists ? Versions::fresh($root::class, $root->getKey()) : null;
        $this->before[$key] = $fresh ? Versions::snapshot($fresh) : null;
    }

    /** A model event fired for $model: watch (before the write) or just mark as touched (after the write). */
    public function seen(Model $model, bool $beforeWrite): void
    {
        $root = Versions::rootOf($model);
        if (! $root) {
            return;
        }
        if ($beforeWrite) {
            $this->watch($root);
        } else {
            $this->touched[Versions::key($root)] ??= [$root::class, $root->getKey()];
        }
    }

    /** A new item (no id yet) is being created: its "before" is "did not exist". */
    public function created(Model $root): void
    {
        $key = Versions::key($root);
        $this->before[$key] ??= null;
        $this->touched[$key] = [$root::class, $root->getKey()];
    }

    public function markRestore(Model $root, int $logId): void
    {
        $this->restoredFrom[Versions::key($root)] = $logId;
    }

    /** Write one history entry per item that changed. Returns the number written. */
    public function flush(): int
    {
        $written = 0;
        foreach ($this->touched as $key => [$class, $id]) {
            $before = $this->before[$key] ?? null;
            $fresh = $id ? Versions::fresh($class, $id) : null;
            $after = $fresh ? Versions::snapshot($fresh) : null;
            if (Versions::hash($before) === Versions::hash($after)) {
                continue; // nothing changed: no entry
            }
            $written += $this->write($class, $id, $before, $after, $fresh, $this->restoredFrom[$key] ?? null) ? 1 : 0;
        }

        return $written;
    }

    private function write(string $class, mixed $id, ?array $before, ?array $after, ?Model $fresh, ?int $restoredFrom): bool
    {
        $actor = auth('admin')->user();
        if (! $actor) {
            return false;
        }

        $action = match (true) {
            $restoredFrom !== null => 'restored',
            $before === null => 'created',
            $after === null => 'deleted',
            ($after['trashed'] ?? false) && ! ($before['trashed'] ?? false) => 'trashed',
            ! ($after['trashed'] ?? false) && ($before['trashed'] ?? false) => 'restored',
            default => 'updated',
        };

        $name = (string) ($after['attributes']['title'] ?? $after['attributes']['name'] ?? $after['attributes']['question'] ?? $after['attributes']['key']
            ?? $before['attributes']['title'] ?? $before['attributes']['name'] ?? $before['attributes']['question'] ?? $before['attributes']['key'] ?? '#'.$id);
        $diff = $action === 'updated' || $action === 'restored' ? Versions::diff($before, $after) : [];
        $type = Versions::label($class);
        $fields = $diff ? ' ('.implode(', ', array_map(fn ($f) => str_replace(['related.', '_'], ['', ' '], $f), array_slice(array_keys($diff), 0, 6))).(count($diff) > 6 ? ', ...' : '').')' : '';
        $verb = $restoredFrom !== null ? 'Restored an earlier version of' : strtolower(ActivityLog::ACTIONS[$action] ?? $action);
        $summary = Str::limit(ucfirst($verb).' '.strtolower($type).' "'.Str::limit($name, 80).'"'.$fields, 490);

        ActivityLog::create([
            'admin_user_id' => $actor->id, 'user_name' => $actor->name, 'user_email' => $actor->email,
            'action' => $action, 'subject_type' => $type, 'subject_class' => $class, 'subject_id' => $id,
            'subject_label' => Str::limit($name, 250), 'summary' => $summary,
            'changes' => ActivityLog::cleanChanges(array_map(fn ($pair) => array_map(fn ($v) => is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) : $v, $pair), $diff)) ?: null,
            'snapshot_before' => $before === null ? null : json_encode($before, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
            'snapshot_after' => $after === null ? null : json_encode($after, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
            'restored_from_id' => $restoredFrom, 'ip' => request()?->ip(),
        ]);

        return true;
    }
}
