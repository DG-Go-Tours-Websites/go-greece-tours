@extends('layouts.app')

{{-- About Us, laid out like gogreecetours.com/about-us (copied 2026-12-19): photo hero + survey, four promises, "Our Story, Your Journey",
     "What Sets Us Apart" (photo + three navy cards), "Our Story", the shared "Why Choose" block, reviews, stats band, payments,
     partners and articles. The page text lives in this view. Styles: .gg-thero* and .gg-ab* in resources/css/greece-home.css. --}}
@php
    $m = fn (string $ref) => \App\Models\Media::where('original_name', 'src:2026/03/'.$ref.'.webp')->first();
    $hero = $m('hero-image-20-scaled');
    $story = $m('Our-Story-Your-Adventure');
    $apart = $m('What-Sets-Us-Apart-2');
    $story2 = $m('Our-Story-2');
    $cards = [
        ['Custom-Tailored Adventures', 'Personalized tours built around your style—independence, luxury, or group fun.'],
        ['Stress-Free Travel', 'We handle every detail from flights to activities so you can relax and enjoy the trip.'],
        ['A Personal Touch', 'Every traveler is unique, and we tailor each trip to fit your needs.'],
    ];
    $cardsPhone = [
        'Whether you seek independence, luxury, or group fun, we create personalized tours for you.',
        'From flights to activities, we handle all the details so you can fully enjoy your journey.',
        'Every traveler is unique, and we go the extra mile to make sure your trip is just for you.',
    ];
    $promises = ['items' => [
        ['', 'Greece, Your Way', 'Exceptional quality, comfort, and clear pricing across all our tailored itineraries.'],
        ['', 'Seamless Adventures', 'We handle the planning for a flawlessly crafted, stress-free Greek getaway.'],
        ['', 'Unlock Greece', 'Discover hidden gems and ancient wonders with authentic, local insider access.'],
        ['', 'Your Greek Story', 'Travel without a single worry with round-the-clock support from our expert team.'],
    ]];
@endphp
@section('solid_header', '1')
@section('content')
<div class="gg-page">
    <section class="gg-thero gg-thero--about" aria-labelledby="about-title">
        @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-thero-in">
            <h1 id="about-title" class="gg-faq-h1">About Us</h1>
            <p class="gg-thero-sub gg-faq-sub">We’re here to make your Greek journey smooth, inspiring, and truly unforgettable.</p>
            <p class="gg-thero-badge gg-thero-badge--gold">Complete the survey below for exclusive access to our top package deals</p>
            <x-gg-quiz plain/>
        </div>
    </section>

    @include('landing.sections.features', ['s' => $promises, 'about' => true])

    <section class="gg-ab-story" aria-labelledby="ab-story-title">
        <div class="gg-ab-story-in">
            <div class="gg-ab-story-img">@if($story)<x-picture :path="$story->path" sizes="(min-width: 1100px) 605px, 100vw" alt="Hikers on a Greek mountain ridge"/>@endif</div>
            <div class="gg-ab-story-txt">
                <h2 id="ab-story-title">Our Story, Your Journey</h2>
                <p>At GoGreeceTours, we specialize in creating unforgettable experiences across one of the world’s most stunning destinations. From the ancient wonders of Athens to the sun-drenched islands of the Aegean, we design tours that immerse you in the true essence of Greece.</p>
                <p>Whether you’re looking for an independent self-drive exploration, a luxurious chauffeur-driven journey, or a comfortable coach tour, we offer travel experiences that are seamless, flexible, and completely unforgettable. Our mission is simple: to help travelers check off their bucket lists and enjoy a once-in-a-lifetime journey through the heart of the Mediterranean.</p>
            </div>
        </div>
    </section>

    <section class="gg-ab-apart" aria-labelledby="ab-apart-title">
        <div class="gg-ab-apart-in" data-gg-snap>
            <div class="gg-ab-apart-img">
                @if($apart)<x-picture :path="$apart->path" sizes="360px" alt=""/>@endif
                <h2 id="ab-apart-title">What Sets Us Apart</h2>
            </div>
            @foreach($cards as $k => [$title, $text])
                <div class="gg-ab-apart-card">
                    <div>
                        <h3>{{ $title }}</h3>
                        <p class="gg-ab-md">{{ $text }}</p><p class="gg-ab-mm">{{ $cardsPhone[$k] }}</p>
                        <button type="button" @click="$store.modal.show()">Get a Quote</button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="gg-ab-our" aria-labelledby="ab-our-title">
        <div class="gg-ab-our-in">
            <div class="gg-ab-our-txt">
                <h2 id="ab-our-title">Our Story</h2>
                <p>GoGreeceTours was born from a passion for travel and a deep appreciation for Greece’s rich history and Mediterranean beauty. What began as sharing local insights with friends has grown into a trusted travel company serving couples, friends, and culture-seekers from across the US and beyond.</p>
                <p>Over the years, we’ve learned that travelers want the freedom to explore without stress—knowing every logistical detail is taken care of. That’s why our tours are built around flexibility, expert planning, and reliable 24/7 support.</p>
                <p>Today, we’re proud to be a part of countless memories, helping people experience Greece in authentic and unforgettable ways.</p>
            </div>
            <div class="gg-ab-our-img">@if($story2)<x-picture :path="$story2->path" sizes="(min-width: 1100px) 637px, 100vw" alt="Travelers enjoying a meal at a Greek taverna"/>@endif</div>
        </div>
    </section>

    @include('partials.gg.why')
    @include('partials.gg.reviews')
    @include('partials.gg.stats')
    @include('partials.gg.payments')
    @include('partials.gg.partners')
    @include('partials.gg.articles')
</div>
@endsection
