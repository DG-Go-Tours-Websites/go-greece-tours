@extends('layouts.app')

{{-- Why Us, copied from gogreecetours.com/why-us (2026-12-19): photo hero + survey, "The Difference Is In The Details" (two rows of text + photo),
     the "Your Journey, Made Seamless" band with five step icons, five alternating step sections, then stats, reviews, payments, partners, articles.
     Text lives in this view; photos are downloaded by `source:import --only=pages`. Styles: .gg-thero--why and .gg-wu* in greece-home.css. --}}
@php
    $m = fn (string $ref) => \App\Models\Media::where('original_name', 'src:'.$ref)->first();
    $hero = $m('2026/03/hero-image-21-scaled.webp');
    $steps = [
        ['Imagine Greece', 'Your journey begins with a spark of inspiration. As you browse our website, you’ll uncover a variety of tour styles—from self-drive escapes and private chauffeur experiences to premium coach journeys. Picture yourself exploring ancient ruins, relaxing by the Aegean Sea, or sipping wine in Santorini. We provide the ideas—you bring the dream to life.', 'Imagine-New-Zealand', 'Planning a trip to Greece: ruins, sea and wine'],
        ['Plan Your Trip', 'Once you’ve shared your travel dates, interests, and must-see spots, we’ll start crafting a custom itinerary that suits your pace and style. Whether you’re after leisurely island hopping, authentic vineyard stops, or scenic coastal drives—this is where your Greek getaway starts to take shape, just the way you imagined it.', 'Plan-Your-Trip-2', 'Planning your custom Greek itinerary'],
        ['Confirm Your Booking', 'Once your custom plan is ready, booking is easy and straightforward. You’ll receive a full itinerary with everything included—from comfortable accommodations to guided excursions. Just review, confirm, and we’ll handle the rest. You’ll also receive a comprehensive travel pack with digital documents, ferry tickets, and insider tips to guide you every step of the way.', 'Confirm-Your-Booking-1', 'Confirming your booking'],
        ['Travel With Ease', 'From the moment you land in Greece, everything is arranged. Your rental car, island ferries, and expert guides are all ready to go. Whether you choose a self-drive or guided tour, you’ll have our 24/7 support on hand. Just relax and enjoy the Mediterranean—we’ll handle the rest.', 'Travel-With-Ease-1', 'Travelling with ease through Greece'],
        ['Experience Greece', 'This is the moment it all comes to life. Feel the warmth of the Mediterranean, connect with ancient culture, and live each day with wonder. From iconic ruins to local vineyards, and pristine beaches to charming cobblestone streets—every moment is part of your unforgettable Greek story.', 'Experience-Greece', 'Experiencing Greece'],
    ];
@endphp
@section('solid_header', '1')
@section('content')
<div class="gg-page">
    <section class="gg-thero gg-thero--about gg-thero--why" aria-labelledby="why-title">
        @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-thero-in">
            <h1 id="why-title" class="gg-faq-h1">Why Us?</h1>
            <p class="gg-thero-sub gg-faq-sub">Discover stress-free travel, tailored itineraries, and expert support designed to make your Greek vacation truly unforgettable.</p>
            <p class="gg-thero-badge gg-thero-badge--gold">Complete the survey below for exclusive access to our top package deals</p>
            <x-gg-quiz plain/>
        </div>
    </section>

    <section class="gg-wu-diff" aria-label="The difference is in the details">
        <div class="gg-wu-diff-in">
            <div class="gg-wu-row">
                <div class="gg-wu-txt">
                    <h2>The Difference Is In The Details</h2>
                    <p>Planning your trip of a lifetime? Don’t just travel—experience Greece the way it was meant to be. At GoGreeceTours, we go beyond the basics. From start to finish, we craft seamless journeys full of comfort, freedom, and awe-inspiring Mediterranean moments you’ll talk about for years.</p>
                </div>
                <div class="gg-wu-img">@if($i = $m('2026/03/The-Difference-Is-In-The-Details-1-scaled.webp'))<x-picture :path="$i->path" sizes="(min-width: 1100px) 630px, 100vw" alt="Travelers enjoying a Greek view"/>@endif</div>
            </div>
            <div class="gg-wu-row gg-wu-row--rev">
                <div class="gg-wu-img">@if($i = $m('2026/03/Our-Simple-Travel-Formula-1-scaled.webp'))<x-picture :path="$i->path" sizes="(min-width: 1100px) 630px, 100vw" alt="Our simple travel formula"/>@endif</div>
                <div class="gg-wu-txt">
                    <h2>Our Simple Travel Formula</h2>
                    <p>We make exploring Greece effortless, enriching, and entirely stress-free. Our streamlined process gives you the freedom to enjoy the Mediterranean—while we handle all the planning behind the scenes. From honeymoons to group vacations, every trip is tailored, organized, and expertly managed from start to finish.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="gg-wu-band" aria-labelledby="wu-band-title">
        <h2 id="wu-band-title">Your Journey, Made Seamless</h2>
        <div class="gg-wu-icons">
            @foreach([[1, 'Imagine<br>Greece'], [2, 'Plan Your<br>Trip'], [3, 'Confirm<br>Your Booking'], [4, 'Travel With<br>Ease'], [5, 'Experience<br>Greece']] as [$n, $label])
                <div class="gg-wu-icon">@if($i = $m('2025/12/'.$n.'.png'))<x-picture :path="$i->path" sizes="68px" alt=""/>@endif<h3>{!! $label !!}</h3></div>
            @endforeach
        </div>
    </section>

    @foreach($steps as $k => [$title, $text, $img, $alt])
        <section class="gg-wu-step {{ $k % 2 ? 'is-alt' : '' }}" aria-labelledby="step-{{ $k + 1 }}">
            <div class="gg-wu-step-in">
                <div class="gg-wu-step-txt">
                    <p class="gg-wu-step-n">Step {{ $k + 1 }}</p>
                    <h2 id="step-{{ $k + 1 }}">{{ $title }}</h2>
                    <p>{{ $text }}</p>
                </div>
                <div class="gg-wu-step-img">@if($i = $m('2026/03/'.$img.'.webp'))<x-picture :path="$i->path" sizes="(min-width: 1100px) 625px, 100vw" :alt="$alt"/>@endif</div>
            </div>
        </section>
    @endforeach

    @include('partials.gg.stats')
    @include('partials.gg.reviews')
    @include('partials.gg.payments')
    @include('partials.gg.partners')
    @include('partials.gg.articles')
</div>
@endsection
