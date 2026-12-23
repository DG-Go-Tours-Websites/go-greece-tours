@extends('admin.layout')
@section('title', 'Delete permanently')
@section('heading', 'Delete permanently')

@section('content')
<div class="max-w-xl rounded-xl bg-white p-6 shadow">
    <p class="font-bold">{{ $label }}: {{ $name }}</p>
    <p class="mt-2 text-sm text-ink-soft">This removes it for good. It cannot be restored from the Trash afterwards (the History keeps its last saved version). Confirm with your password or a passkey.</p>

    @if($errors->any())<div class="mt-3 rounded-lg border-l-4 border-red-600 bg-red-50 p-3 text-sm" role="alert">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif

    <form method="post" action="{{ route('admin.trash.destroy', [$type, $m->id]) }}" class="mt-4 space-y-3" data-reconfirm-form>
        @csrf @method('DELETE')
        <input type="hidden" name="passkey_id"><input type="hidden" name="passkey_client_data"><input type="hidden" name="passkey_authenticator_data"><input type="hidden" name="passkey_signature">
        <label class="block text-sm font-bold" for="password">Your password</label>
        <input id="password" type="password" name="password" class="field-input w-full" autocomplete="current-password">
        <div class="flex flex-wrap gap-3"><button class="btn btn-primary btn-sm">Delete permanently</button><a class="btn btn-outline btn-sm" href="{{ route('admin.trash.index') }}">Cancel</a></div>
    </form>

    @if($hasPasskey)
        <div class="mt-4 border-t pt-4" data-passkey-reconfirm data-options-url="{{ route('admin.trash.passkey-options') }}">
            <p class="text-sm text-ink-soft">Or use a passkey instead of the password.</p>
            <button class="btn btn-outline btn-sm mt-2" type="button">Delete permanently with a passkey</button>
            <p class="field-error mt-2" role="alert" data-passkey-error hidden></p>
        </div>
        @vite('resources/js/passkey.js')
    @endif
</div>
@endsection
