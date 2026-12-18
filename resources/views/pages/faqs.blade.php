@extends('layouts.app')

{{-- FAQs, laid out from the owner's reference screenshot: photo hero with the survey card, questions grouped under small
     headings (open row = navy bar + white answer panel, one open at a time), then the shared home sections.
     Questions: Admin > FAQs ("Shows on" = General). Groups: first 22 questions in 5 groups, otherwise one list.
     Styles: .gg-thero* (shared with the tour pages) and .gg-faq* in resources/css/greece-home.css. --}}
@php
    $heroMedia = \App\Models\Media::where('original_name', 'src:2026/03/hero-image-26-scaled.webp')->first();
    $groups = $faqs->count() === 22
        ? [['General Information', 3], ['Booking & Payments', 5], ['Tours & Itineraries', 5], ['Travel Requirements', 4], ['On Tour', 5]]
        : [[null, $faqs->count()]];
    $n = 0;
@endphp
@section('solid_header', '1')
@section('content')
<div class="gg-page">
    <section class="gg-thero" aria-labelledby="faq-title">
        @if($heroMedia)<x-picture :path="$heroMedia->path" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-thero-in">
            <h1 id="faq-title" class="gg-faq-h1">Frequently Asked Questions</h1>
            <p class="gg-thero-sub gg-faq-sub">We’re here to make your Greek journey smooth, inspiring, and truly unforgettable.</p>
            <p class="gg-thero-badge gg-thero-badge--gold">Complete the survey below for exclusive access to our top package deals</p>
            <x-gg-quiz plain/>
        </div>
    </section>

    <section class="gg-faq" aria-label="Questions and answers">
        <div class="gg-faq-in">
            @if($faqs->isEmpty())
                <p class="gg-faq-empty">Our FAQs are on their way. In the meantime, ask us anything and we will reply personally.</p>
            @endif
            @foreach($groups as [$label, $size])
                <div class="gg-faq-group">
                    @if($label)<h2 class="gg-faq-label">{{ $label }}</h2>@endif
                    @foreach($faqs->slice($n, $size) as $faq)
                        @php $n++; @endphp
                        <details class="gg-faq-item" name="faq" @if($n === 1) open @endif>
                            <summary>{{ $n }}. {{ $faq->question }}</summary>
                            <div class="gg-faq-a">{!! \App\Support\Html::clean(str_starts_with(trim($faq->answer), '<') ? $faq->answer : '<p>'.e($faq->answer).'</p>') !!}</div>
                        </details>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    @include('partials.gg.stats')
    @include('partials.gg.reviews')
    @include('partials.gg.payments')
    @include('partials.gg.partners')
    @include('partials.gg.articles')
</div>
@endsection
