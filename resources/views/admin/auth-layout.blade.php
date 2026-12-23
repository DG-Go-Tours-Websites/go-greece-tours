<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | {{ $site['brand_name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/passkey.js'])
</head>
{{-- Sign-in screens (password, two-factor code): a photo panel with the brand on one side, the form card on the other. On phones the panel is a short band above the card. --}}
<body class="admin-theme min-h-screen bg-brand-sky-light text-brand-navy">
<div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">

    <aside class="relative isolate flex flex-col justify-between overflow-hidden bg-brand-blue px-6 py-8 text-white sm:px-10 lg:px-14 lg:py-12">
        <img src="{{ asset('images/home/hero.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" fetchpriority="high">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-blue/95 via-brand-blue/80 to-brand-navy/90"></div>
        <div class="absolute -bottom-24 -right-24 -z-10 h-72 w-72 rounded-full border-[28px] border-white/10"></div>
        <div class="absolute -top-16 left-1/3 -z-10 h-40 w-40 rounded-full bg-brand-red/30 blur-3xl"></div>

        <a href="{{ url('/') }}" class="inline-flex w-max items-center" aria-label="{{ $site['brand_name'] }} website">
            <img src="{{ asset('images/home/logo-white.webp') }}" alt="{{ $site['brand_name'] }}" class="h-14 w-auto lg:h-16" width="64" height="64">
        </a>

        <div class="my-8 max-w-md lg:my-0">
            <p class="text-sm font-bold uppercase tracking-[.2em] text-brand-gold">Admin</p>
            <h2 class="mt-3 text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">Everything for your Greece tours, in one place.</h2>
            <ul class="mt-6 hidden space-y-3 text-white/90 sm:block lg:mt-8">
                @foreach(['Packages, itineraries and photos', 'Enquiries, tracking and follow-up', 'Pages, guides and reviews'] as $point)
                    <li class="flex items-center gap-3">
                        <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand-red text-xs" aria-hidden="true">&#10003;</span>{{ $point }}
                    </li>
                @endforeach
            </ul>
        </div>

        <p class="hidden text-sm text-white/70 lg:block">&copy; {{ date('Y') }} {{ $site['brand_name'] }}</p>
    </aside>

    <main class="flex items-center justify-center px-4 py-10 sm:px-8 lg:py-12">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-7 shadow-card sm:p-9">
            @yield('card')
        </div>
    </main>
</div>
</body>
</html>
