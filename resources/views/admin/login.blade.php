@extends('admin.auth-layout')
@section('title', 'Admin login')

@section('card')
    <h1 class="text-3xl font-bold">Welcome back</h1>
    <p class="mt-1 text-ink-soft">Sign in to manage {{ $site['brand_name'] }}.</p>

    <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-7 space-y-5">
        @csrf
        <div>
            <label for="email" class="field-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com" class="field-input">
        </div>
        <div>
            <label for="password" class="field-label">Password</label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password" class="field-input pr-20">
                <button type="button" class="absolute inset-y-0 right-0 px-4 text-sm font-bold text-brand-blue hover:text-brand-red" aria-controls="password" aria-pressed="false"
                        onclick="var i=document.getElementById('password');var s=i.type==='password';i.type=s?'text':'password';this.textContent=s?'Hide':'Show';this.setAttribute('aria-pressed',s)">Show</button>
            </div>
        </div>
        @error('email')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        @if(session('status'))<p class="font-bold text-green-800">{{ session('status') }}</p>@endif
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="accent-brand-red"> Keep me signed in</label>
        <button class="btn btn-primary btn-lg w-full" type="submit">Sign in</button>
    </form>

    <div class="my-6 flex items-center gap-3 text-xs font-bold uppercase tracking-widest text-ink-soft" aria-hidden="true"><span class="h-px flex-1 bg-gray-200"></span>or<span class="h-px flex-1 bg-gray-200"></span></div>

    <div data-passkey-login data-options-url="{{ route('admin.login.passkey.options') }}" data-login-url="{{ route('admin.login.passkey') }}">
        <button class="btn btn-outline w-full" type="button">
            <svg class="mr-2 h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="M10.85 12.15 19 4m-3 3 3 3m-6-1 2 2"/></svg>
            Sign in with a passkey
        </button>
        <p class="field-error mt-2" role="alert" data-passkey-error hidden></p>
    </div>

    <p class="mt-7 text-center text-sm text-ink-soft"><a class="underline hover:text-brand-red" href="{{ url('/') }}">&larr; Back to the website</a></p>
@endsection
