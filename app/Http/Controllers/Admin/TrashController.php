<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Services\History\Restorer;
use App\Services\History\VersionContext;
use App\Services\History\Versions;
use App\Services\Security\Passkeys;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

/** Admin > Trash (Administrators only): deleted items wait here 60 days. Restore, or delete permanently after re-confirming. */
class TrashController extends AdminController
{
    public const DAYS = 60;

    /** Items in the Trash: [type slug => class]. Enquiries are not here: they are never soft-deleted. */
    private function classes(): array
    {
        $out = [];
        foreach (array_keys(Versions::ROOTS) as $class) {
            if (Versions::usesTrash($class)) {
                $out[strtolower(class_basename($class))] = $class;
            }
        }

        return $out;
    }

    private function find(string $type, int $id): Model
    {
        $class = $this->classes()[$type] ?? abort(404);

        return $class::onlyTrashed()->findOrFail($id);
    }

    public function index(Request $request)
    {
        $items = collect();
        foreach ($this->classes() as $type => $class) {
            foreach ($class::onlyTrashed()->get() as $m) {
                $items->push(['type' => $type, 'label' => Versions::label($class), 'model' => $m, 'name' => Versions::label_of($m), 'deleted_at' => $m->deleted_at, 'purge_at' => $m->deleted_at->copy()->addDays(self::DAYS)]);
            }
        }

        return view('admin.trash.index', ['items' => $items->sortByDesc('deleted_at')->values(), 'days' => self::DAYS]);
    }

    public function restore(Request $request, string $type, int $id, Restorer $restorer)
    {
        $m = $this->find($type, $id);
        $class = $m::class;
        app(VersionContext::class)->watch($m);

        if ($conflict = $restorer->slugConflict($class, $m->id, $m->slug ?? null)) {
            $new = \Illuminate\Support\Str::slug((string) $request->input('new_slug'));
            if ($new === '' || $restorer->slugConflict($class, $m->id, $new)) {
                throw ValidationException::withMessages(['new_slug' => 'Another item already uses the address "'.$conflict.'". Type a new address (slug) to restore this one.']);
            }
            $m->slug = $new;
            $m->save();
        }
        $m->restore();

        return back()->with('status', Versions::label($class).' "'.Versions::label_of($m).'" restored from the Trash.');
    }

    /** Asks for the password or a passkey before an item is erased for good. */
    public function confirmDelete(string $type, int $id)
    {
        $m = $this->find($type, $id);

        return view('admin.trash.delete', ['m' => $m, 'type' => $type, 'label' => Versions::label($m::class), 'name' => Versions::label_of($m), 'hasPasskey' => auth('admin')->user()->passkeys()->exists()]);
    }

    public function passkeyOptions(Request $request, Passkeys $passkeys)
    {
        return response()->json($passkeys->loginOptions($request));
    }

    public function destroy(Request $request, string $type, int $id, Passkeys $passkeys)
    {
        $m = $this->find($type, $id);
        $user = auth('admin')->user();

        // Too many wrong tries in a row: wait (the sign-in lock-out does not cover this screen).
        $tries = 'trash-reconfirm:'.$user->id;
        if ((int) Cache::get($tries, 0) >= 5) {
            throw ValidationException::withMessages(['password' => 'Too many wrong attempts. Wait a few minutes and try again.']);
        }

        $ok = false;
        if ($request->filled('passkey_id')) {
            $verified = $passkeys->verify($request, (string) $request->input('passkey_id'), (string) $request->input('passkey_client_data'), (string) $request->input('passkey_authenticator_data'), (string) $request->input('passkey_signature'));
            $ok = $verified && $verified->id === $user->id;
        } elseif ($request->filled('password')) {
            $ok = Hash::check((string) $request->input('password'), $user->password);
        }
        if (! $ok) {
            Cache::put($tries, (int) Cache::get($tries, 0) + 1, now()->addMinutes(10));
            throw ValidationException::withMessages(['password' => 'That did not check out. Enter your password or use your passkey.']);
        }
        Cache::forget($tries);

        $label = Versions::label($m::class);
        $name = Versions::label_of($m);
        try {
            $this->erase($m);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withErrors(['password' => 'It cannot be deleted permanently because other items still use it. Restore it or move those items first.']);
        }
        ActivityLog::record('deleted', null, null, 'Deleted permanently from the Trash: '.strtolower($label).' "'.$name.'"');

        return redirect()->route('admin.trash.index')->with('status', $label.' "'.$name.'" deleted permanently.');
    }

    /** Hard delete one trashed item (the History keeps its last snapshot). */
    public static function erase(Model $m): void
    {
        $m->forceDelete();
    }
}
