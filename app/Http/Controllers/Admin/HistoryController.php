<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Services\History\Restorer;
use App\Services\History\Versions;
use Illuminate\Http\Request;

/**
 * Admin > History: who changed what and when. Everyone with access can read it; entries cannot be edited or deleted from the admin.
 * Restoring an old version is for Administrators only (the restore routes are not in AdminUser::EDITOR_AREAS, and the controller checks too).
 */
class HistoryController extends AdminController
{
    /** Editors see the content areas they work in, nothing about logins, settings or other users. */
    private function visible()
    {
        $user = auth('admin')->user();
        $q = ActivityLog::query();
        if ($user && $user->isEditor()) {
            $q->where(fn ($w) => $w->whereIn('subject_class', [\App\Models\Package::class, \App\Models\Post::class, \App\Models\Page::class, \App\Models\TourType::class, \App\Models\Destination::class, \App\Models\TravelStyle::class])->orWhere('subject_type', 'Media'));
        }

        return $q;
    }

    public function index(Request $request)
    {
        $f = $request->validate([
            'user' => ['nullable', 'string', 'max:190'], 'action' => ['nullable', 'string', 'max:30'], 'area' => ['nullable', 'string', 'max:60'],
            'from' => ['nullable', 'date'], 'to' => ['nullable', 'date'], 'q' => ['nullable', 'string', 'max:100'],
        ]);

        $logs = $this->visible()
            ->when($f['user'] ?? null, fn ($q, $v) => $q->where('user_email', $v))
            ->when($f['action'] ?? null, fn ($q, $v) => $q->where('action', $v))
            ->when($f['area'] ?? null, fn ($q, $v) => $q->where('subject_type', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->where('created_at', '>=', $v.' 00:00:00'))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->where('created_at', '<=', $v.' 23:59:59'))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w->where('summary', 'like', "%{$v}%")->orWhere('subject_label', 'like', "%{$v}%")))
            ->latest('created_at')->latest('id')
            ->paginate(40)->withQueryString();

        return view('admin.history', [
            'logs' => $logs,
            'users' => $this->visible()->whereNotNull('user_email')->distinct()->orderBy('user_email')->pluck('user_name', 'user_email'),
            'areas' => $this->visible()->whereNotNull('subject_type')->distinct()->orderBy('subject_type')->pluck('subject_type'),
        ]);
    }

    /** One entry with the before and after side by side. */
    public function show(ActivityLog $log, Restorer $restorer)
    {
        abort_unless($this->visible()->whereKey($log->id)->exists(), 404);

        $before = $restorer->target($log, 'before');
        $after = $restorer->target($log, 'after');

        return view('admin.history-show', [
            'log' => $log, 'before' => $before, 'after' => $after,
            'diff' => $before || $after ? Versions::diff($before, $after) : [],
            'canBefore' => $restorer->canRestore($log, 'before'), 'canAfter' => $restorer->canRestore($log, 'after'),
            'can' => auth('admin')->user()->isAdministrator(),
            'restoredFrom' => $log->restored_from_id ? ActivityLog::find($log->restored_from_id) : null,
        ]);
    }

    /** Step 1: the side-by-side preview with a tick box per field. Nothing is changed yet. */
    public function restoreForm(ActivityLog $log, string $which, Restorer $restorer)
    {
        abort_unless(auth('admin')->user()->isAdministrator(), 403);
        abort_unless(in_array($which, ['before', 'after'], true) && $restorer->canRestore($log, $which), 404);

        return view('admin.history-restore', ['log' => $log, 'which' => $which, 'plan' => $restorer->plan($log, $which)]);
    }

    /** Step 2: the person confirmed. Same validation and clean-up as a normal save; the result is a new History entry. */
    public function restore(Request $request, ActivityLog $log, string $which, Restorer $restorer)
    {
        abort_unless(auth('admin')->user()->isAdministrator(), 403);
        abort_unless(in_array($which, ['before', 'after'], true) && $restorer->canRestore($log, $which), 404);

        $data = $request->validate([
            'confirm' => ['accepted'], 'fields' => ['nullable', 'array'], 'fields.*' => ['string', 'max:80'],
            'groups' => ['nullable', 'array'], 'groups.*' => ['string', 'max:80'], 'new_slug' => ['nullable', 'string', 'max:150'],
        ], ['confirm.accepted' => 'Tick the box to confirm the restore.']);

        $result = $restorer->apply($log, $which, $data['fields'] ?? [], $data['groups'] ?? [], $data['new_slug'] ?? null);

        $message = $result['changed']
            ? 'Restored. This is saved as a new line in the History, so you can undo it the same way.'
            : 'Nothing changed: the item already matches that version.';
        if ($result['warnings']) {
            $message .= ' Please note: '.implode(' ', $result['warnings']);
        }

        return redirect()->route('admin.history.index')->with('status', $message);
    }
}
