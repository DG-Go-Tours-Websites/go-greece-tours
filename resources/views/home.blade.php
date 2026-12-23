@extends('layouts.app')

{{-- Home page of gogreecetours.com, measured at 1440px (2026-12-15). Section order as on the source: hero + survey, ticker, Explore Greece,
     Special Offers, Three Ways To Travel, Why Choose, three package sliders, stats band, reviews, payments, gallery, partners, articles.
     Styles: resources/css/greece-home.css (.gg-*). Not copied: the source's per-card "people booked" / "customer reviews" counters (no data behind them)
     and its New Zealand ticker text. --}}
@php
    $img = fn (string $n) => asset('images/home/'.$n.'.webp');
    $byType = $packages->groupBy(fn ($p) => $p->tourType?->slug);
    // The packages in each home slider, in the order gogreecetours.com shows them.
    $homeSlugs = ['self-drive' => ['mainland-to-island-peloponnese-to-paros-adventures','cyclades-santorini-amorgos-paros','discover-epirus-a-scenic-drive-journey','peloponnese-coastal-escape-drive','the-ultimate-crete-drive-experience','historic-greece-road-adventure'],'chauffeur-driven' => ['peloponnese-seaside-discovery-beaches-villages-and-heritage','private-journey-to-delphi-and-meteora','ancient-mainland-greece-zakynthos-a-private-journey','private-driver-journey-through-the-peloponnese-coast','peloponnes-to-paros-chauffeur-tour','secret-cyclades-santorini-to-paros'],'coach-tours' => ['greece-from-north-to-crete-a-15-day-cultural-journeyancient-dion-and-thessaloniki','essence-of-the-greek-islands','greeces-ancient-treasures-athens-meteora-and-the-peloponnese','curated-greece-heritage-coasts','timeless-italy-and-greece','greek-heritage-corfu-island-escape']];
    $inclusions = [
        'self-drive' => ['Rental Car', 'Flexible Pace', '3-4 Star Hotels', 'Curated Activities'],
        'chauffeur-driven' => ['Private Driver', 'Flexible Pace', '3-4 Star Hotels', 'Curated Activities'],
        'coach-tours' => ['Coach Transport', 'Expert Guide', '3-4 Star Hotels', 'Curated Activities'],
    ];
    $rows = [
        ['self-drive', 'Self-Drive Tours Packages', 'Enjoy Freedom & Flexibility', 'side-self-drive', 'side-icon-self-drive', 'gg-pk', false],
        ['chauffeur-driven', 'Chauffeur Driven Packages', 'Enjoy Comfort & Luxury', 'side-chauffeur', 'side-icon-chauffeur', 'gg-pk is-white', true],
        ['coach-tours', 'Coach Tours Packages', 'Relax & Explore with Others', 'side-coach', 'side-icon-coach', 'gg-pk', false],
    ];
    $ways = [
        ['self-drive', 'Self Drive', 'way-self-drive', 'icon-self-drive', 'For independent travelers, our self-drive tours are the ideal choice. Enjoy a personalized itinerary, your own rental vehicle, and comfortable, pre-booked accommodations for a seamless Mediterranean adventure.'],
        ['chauffeur-driven', 'Chauffeur Driven', 'way-chauffeur', 'icon-chauffeur', 'For those who crave elevated comfort and luxury, our chauffeur-driven tours provide a stress-free way to explore Greece. Sit back, relax, and let your private driver navigate the scenic roads while we take care of every detail.'],
        ['coach-tours', 'Coach Tours', 'way-coach', 'icon-coach', 'Perfect for those who prefer to unwind, socialize, and let someone else take the wheel. Travel in comfort on air-conditioned coaches, with professional drivers and guides handling every detail of your Greek journey.'],
    ];
    $ticker = $packages->pluck('title')->take(14)->all();
@endphp

@push('head')
    <link rel="preload" as="image" href="{{ $img('hero') }}" fetchpriority="high">
@endpush

@section('content')
<div class="gg-page">
    {{-- Hero --}}
    <section class="gg-hero" style="background-image:url('{{ $img('hero') }}')" aria-labelledby="hero-title">
        <div class="gg-hero-in">
            <div class="gg-hero-col">
                <p class="gg-eyebrow">120+ Locations Across Greece</p>
                <h1 id="hero-title">Discover Greece,<br><em>your</em> way.</h1>
                <p class="gg-hero-lead">Self‑drive, chauffeur‑driven, or guided coach — tailor‑made Greek itineraries with hand‑picked hotels, curated activities and a team on call every day of your trip.</p>
                <div class="gg-hero-rule" aria-hidden="true"></div>
                <div class="gg-hero-stats">
                    <div><p class="gg-hn">120+</p><p>Greece<br>Locations</p></div>
                    <div><p class="gg-hn">89</p><p>Private<br>Tours</p></div>
                    <div><p class="gg-hn">15</p><p>Professional Guides</p></div>
                    <div><p class="gg-hn">182+</p><p>Excellent<br>Reviews</p></div>
                </div>
            </div>
            <div class="gg-hero-col"><x-gg-quiz/></div>
        </div>
    </section>
    <div class="gg-ticker" aria-hidden="true"><div class="gg-ticker-track">@for($r = 0; $r < 2; $r++)@foreach($ticker as $t)<span>{{ $t }}</span>@endforeach @endfor</div></div>

    {{-- Explore Greece --}}
    <section class="gg-explore gg-sec" aria-labelledby="about-title">
        <div class="gg-wrap gg-explore-in">
            <div class="gg-explore-img" style="background-image:url('{{ $img('explore') }}')" role="img" aria-label="The Acropolis in Athens"></div>
            <div class="gg-explore-txt">
                <p class="gg-eyebrow">Explore Greece</p>
                <h2 id="about-title" class="gg-h2">Explore Greece: A World of Discovery Awaits</h2>
                <p class="gg-lead">A journey through Greece is more than a vacation; it’s an opportunity to immerse yourself in a land where ancient history, rich culture, and stunning Mediterranean landscapes come together. At GoGreeceTours, we believe every traveler deserves an experience that feels personal and inspiring. Our tours are designed to capture the true essence of this extraordinary country, creating memories you’ll carry long after your trip ends.</p>
                <button type="button" class="gg-btn gg-btn-275" @click="$store.modal.show()">Get Quote Now!</button>
            </div>
        </div>
    </section>

    @include('partials.gg.offer')

    {{-- Three ways to travel --}}
    <section class="gg-sec" aria-labelledby="ways-title">
        <div class="gg-wrap gg-ways-in">
            <p class="gg-eyebrow">Three Ways To Travel</p>
            <h2 id="ways-title" class="gg-h2">The Perfect Way to Explore Greece</h2>
            <p class="gg-lead">At GoGreeceTours, we offer three incredible ways to experience the ancient beauty and rich culture of Greece, making it easy for you and your loved ones to travel your way:</p>
            <div class="gg-ways-grid">
                @foreach($ways as [$slug, $name, $photo, $icon, $text])
                    <article class="gg-way">
                        <a href="{{ route('tours.show', $slug) }}" class="gg-way-img" style="background-image:url('{{ $img($photo) }}')" aria-label="{{ $name }} tours"><img src="{{ $img($icon) }}" alt="" width="120" height="120"></a>
                        <div class="gg-way-body">
                            <div class="gg-way-head">
                                <h3>{{ $name }}</h3>
                                <div class="gg-way-it"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="4.5" width="18" height="16" rx="1.5"/><path d="M3 9h18M8 2.5v4M16 2.5v4M7 13h2M11 13h2M15 13h2M7 16.5h2M11 16.5h2"/></svg>Custom Built Itinerary</div>
                                <div class="gg-way-stars"><img src="{{ $img('stars') }}" alt="5 stars" width="83" height="14" loading="lazy"><a href="{{ route('testimonials') }}">{{ ['self-drive' => 24, 'chauffeur-driven' => 28, 'coach-tours' => 25][$slug] }} reviews</a></div>
                                <hr>
                            </div>
                            <p>{{ $text }}</p>
                            <div class="gg-way-cta">
                                <button type="button" class="gg-btn" data-title="Get a quote: {{ $name }}" @click="$store.modal.show({form:'tour_card', ...$el.dataset})">Get a Quote</button>
                                <a class="more" href="{{ route('tours.show', $slug) }}">View Details</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.gg.why')

    {{-- Package sliders --}}
    @foreach($rows as $n => [$slug, $title, $tag, $sidePhoto, $sideIcon, $cls, $rev])
        @php
            $order = $homeSlugs[$slug] ?? [];
            $list = collect($order)->map(fn ($s) => $packages->firstWhere('slug', $s))->filter()->values();
            if ($list->isEmpty()) { $list = ($byType[$slug] ?? collect())->take(6); }
            $sliderCount = $list->count();
            // Phones page through every package of the type (3 a page, Coach 6); the desktop slider shows only the featured ones.
            $list = $list->concat(($byType[$slug] ?? collect())->reject(fn ($p) => $list->contains('id', $p->id))->values());
        @endphp
        @continue($list->isEmpty())
        <section class="{{ $cls }} gg-sec" data-row="{{ $slug }}" aria-labelledby="pk-{{ $slug }}">
            <div class="gg-wrap gg-pk-in">
                @if($n === 0)
                    <h2 class="gg-h2" id="pk-{{ $slug }}">Top All-Inclusive Tours You’ll Love</h2>
                    <p class="gg-lead">Our tours cover everything—accommodation, meals, transfers, and activities. These traveler favorites offer comfort, convenience, and unforgettable adventures.</p>
                @endif
                <div class="gg-pk-row {{ $rev ? 'is-rev' : '' }}">
                    <a href="{{ route('tours.show', $slug) }}" class="gg-pk-side" style="background-image:url('{{ $img($sidePhoto) }}')">
                        <img src="{{ $img($sideIcon) }}" alt="" width="69" height="66">
                        <h3 @if($n !== 0) id="pk-{{ $slug }}" @endif>{{ $title }}</h3>
                        <p class="gg-pk-tag">{{ $tag }}</p>
                    </a>
                    <div class="gg-car" data-gg-slider data-per="2" data-gap="30">
                        <div class="gg-car-vp" data-gg-vp>
                            <div class="gg-car-track" data-gg-track data-gg-pages="{{ $slug === 'coach-tours' ? 6 : 3 }}">
                                @foreach($list as $k => $package)<div class="gg-car-slide{{ $k >= $sliderCount ? ' gg-m-only' : '' }}">@include('partials.gg.package-card', ['package' => $package])</div>@endforeach
                            </div>
                        </div>
                        <button type="button" class="gg-car-btn prev" data-gg-prev aria-label="Previous"><svg viewBox="0 0 24 40" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 2L4 20l16 18"/></svg></button>
                        <button type="button" class="gg-car-btn next" data-gg-next aria-label="Next"><svg viewBox="0 0 24 40" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 2l16 18L4 38"/></svg></button>
                        <div class="gg-car-dots" data-gg-dots></div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    @include('partials.gg.stats')

    @include('partials.gg.reviews')

    @include('partials.gg.payments')

    {{-- Gallery --}}
    <section class="gg-gal" aria-labelledby="gal-title">
        <div class="gg-gal-head">
            <h2 id="gal-title" style="margin:0;font:600 40px/44px var(--gg-serif);color:var(--gg-navy)">Gallery</h2>
            <p>Step into the beauty of Greece through our gallery. Each photo tells a story of breathtaking landscapes, vibrant culture, and unforgettable adventures</p>
        </div>
        <div class="gg-gal-vp" data-gg-slider data-slide-w="360" data-gap="0">
            <div data-gg-vp style="overflow:hidden"><div class="gg-gal-track" data-gg-track>
                @foreach([['gallery-1', 'Admire the Acropolis of Athens'], ['gallery-2', 'Behold the monasteries of Meteora'], ['gallery-3', 'Drink Greece’s iconic spirit'], ['gallery-4', 'Hike the Samaria Gorge'], ['gallery-5', 'Share a toast in Mykonos'], ['gallery-6', 'Wander Elafonisi pink beach']] as [$g, $alt])
                    <img src="{{ $img($g) }}" alt="{{ $alt }}" width="360" height="360" loading="lazy">
                @endforeach
            </div></div>
            <button type="button" class="gg-gal-btn prev" data-gg-prev aria-label="Previous"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M15 4L7 12l8 8"/></svg></button>
            <button type="button" class="gg-gal-btn next" data-gg-next aria-label="Next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M9 4l8 8-8 8"/></svg></button>
        </div>
    </section>

    @include('partials.gg.partners')

    @include('partials.gg.articles')

</div>
@endsection
