@extends('layouts.app')

{{-- Landing pages = the three tour-type pages copied from gogreecetours.com (/self-drive/, /chauffeur-driven/, /coach-tours/).
     Content lives in pages.data.sections (Admin > Pages; seeded by `php artisan source:import` from database/seeders/data/source/landings/*.php).
     Same section order as the source: hero + survey, four promises, intro, package grid, then the shared home sections
     (special offer, stats, reviews, payments, partners, articles). Styles: resources/css/greece-home.css (.gg-t*). --}}
@section('solid_header', '1')
@section('content')
<div class="gg-page">
    @foreach($sections as $n => $s)
        @continue(($s['slot'] ?? null) === 'after_offer')
        @includeIf('landing.sections.'.($s['type'] ?? 'missing'), ['s' => $s, 'n' => $n])
    @endforeach
    @include('partials.gg.offer')
    @foreach($sections as $n => $s)
        @if(($s['slot'] ?? null) === 'after_offer')
            @includeIf('landing.sections.'.($s['type'] ?? 'missing'), ['s' => $s, 'n' => $n])
        @endif
    @endforeach
    @include('partials.gg.stats')
    @include('partials.gg.reviews')
    @include('partials.gg.payments')
    @include('partials.gg.partners')
    @include('partials.gg.articles')
</div>
@endsection
