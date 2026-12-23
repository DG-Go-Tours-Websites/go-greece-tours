@extends('admin.auth-layout')
@section('title', 'Enter your code')

@section('card')
    <h1 class="text-3xl font-bold">Enter your code</h1>
    <p class="mt-1 text-ink-soft">Open your authenticator app and type the 6-digit code. Lost your phone? Type one of your recovery codes.</p>
    <form method="POST" action="{{ route('admin.login.code.submit') }}" class="mt-7 space-y-5">
        @csrf
        <div>
            <label for="code" class="field-label">Code</label>
            <input id="code" name="code" required autofocus autocomplete="one-time-code" inputmode="numeric" maxlength="20" placeholder="123456" class="field-input text-center text-xl tracking-[.3em]">
        </div>
        @error('code')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        <button class="btn btn-primary btn-lg w-full" type="submit">Verify</button>
    </form>
    <p class="mt-6 text-center text-sm"><a class="underline hover:text-brand-red" href="{{ route('admin.login') }}">&larr; Back to sign in</a></p>
@endsection
