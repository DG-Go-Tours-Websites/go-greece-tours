@extends('layouts.app')

{{-- Testimonials (own design in the site tokens): photo hero with the survey card, the shared "What Our Explorers Say" reviews section (also used on the home page), then the shared stats band. --}}
@php $hero = \App\Models\Media::where('original_name', 'owner:testimonials-hero.png')->first(); @endphp
@section('solid_header', '1')
@section('content')
<div class="gg-page">
    <section class="gg-thero gg-thero--about gg-thero--rev" aria-labelledby="tr-title">
        @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-thero-in">
            <h1 id="tr-title" class="gg-faq-h1">Testimonials</h1>
            <p class="gg-thero-sub gg-faq-sub">See what travelers from around the world are saying about their unforgettable Greek journeys with us.</p>
            <p class="gg-thero-badge gg-thero-badge--gold">Complete the survey below for exclusive access to our top package deals</p>
            <x-gg-quiz plain/>
        </div>
    </section>

    @include('partials.gg.reviews')

    @include('partials.gg.stats')
    @include('partials.gg.payments')
    @include('partials.gg.partners')
</div>
@endsection
