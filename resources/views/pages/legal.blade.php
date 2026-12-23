@extends('layouts.app')

{{-- Terms and Privacy, laid out like gogreecetours.com/terms-and-conditions and /privacy-policy (2026-12-23): solid header, photo hero
     (title + "Last Updated"), the page text full width, then the shared stats, reviews, payments, partners and articles sections.
     The text is the page's rich text (Admin > Pages); a leading "Last Updated: ..." paragraph is shown in the hero. Styles: .gg-lg* in greece-home.css. --}}
@php
    $hero = \App\Models\Media::where('original_name', 'src:2025/10/hero-image-40-scaled.webp')->first();
    $body = $content;
    $updated = null;
    if (preg_match('~^\s*<p>\s*(Last Updated:[^<]*)</p>~i', $body, $m)) {
        $updated = trim($m[1]);
        $body = preg_replace('~^\s*<p>\s*Last Updated:[^<]*</p>~i', '', $body, 1);
    }
@endphp
@section('solid_header', '1')
@section('content')
<div class="gg-page">
    <section class="gg-lg-hero" aria-labelledby="lg-title">
        @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-lg-hero-in">
            <h1 id="lg-title">{{ $page->title }}</h1>
            @if($updated)<p>{{ $updated }}</p>@endif
        </div>
    </section>

    <section class="gg-lg-body" aria-label="{{ $page->title }}">
        <div class="gg-lg-body-in">{!! $body !!}</div>
        <p class="gg-lg-version">Version {{ \App\Models\Setting::get('terms_version', config('gogreece.terms_version')) }}</p>
    </section>

    @include('partials.gg.stats')
    @include('partials.gg.reviews')
    @include('partials.gg.payments')
    @include('partials.gg.partners')
    @include('partials.gg.articles')
</div>
@endsection
