@extends('layouts.app')

{{-- Meet Our Team, copied from gogreecetours.com/meet-our-team (2026-12-19): photo hero + survey, four-column card grid (photo, name, intro,
     Facebook + "See More" pop-up), then the stats band. People: Admin > Team (name, bio, photo, order); SEO text: Admin > Pages > Meet Our Team.
     Styles: .gg-thero--team and .gg-tm* in resources/css/greece-home.css. --}}
@php $hero = \App\Models\Media::where('original_name', 'src:2026/03/hero-image-22-scaled.webp')->first(); @endphp
@section('solid_header', '1')
@section('content')
<div class="gg-page" x-data="{ open: null }" @keydown.escape.window="open = null" x-effect="document.body.classList.toggle('overflow-hidden', open !== null)">
    <section class="gg-thero gg-thero--about gg-thero--team" aria-labelledby="team-title">
        @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-thero-in">
            <h1 id="team-title" class="gg-faq-h1">Meet Our Team</h1>
            <p class="gg-thero-sub gg-faq-sub">Meet the passionate travel experts who bring your Greece adventure to life.</p>
            <p class="gg-thero-badge gg-thero-badge--gold">Complete the survey below for exclusive access to our top package deals</p>
            <x-gg-quiz plain/>
        </div>
    </section>

    <section class="gg-tm" aria-label="Our travel consultants">
        <ul class="gg-tm-grid">
            @foreach($members as $m)
                <li class="gg-tm-cell">
                    <article class="gg-tm-card">
                        <div class="gg-tm-photo">@if($m->image)<x-picture :path="$m->image" sizes="283px" :alt="$m->name.', '.($m->role ?: 'travel consultant')"/>@endif</div>
                        <div class="gg-tm-body">
                            <h2>{{ $m->name }}</h2>
                            @if($m->bio)<p>{{ $m->bio }}</p>@endif
                            <div class="gg-tm-actions">
                                @if(! empty($site['facebook_url']))<a href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" class="gg-tm-fb" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 8V6.5c0-.7.2-1 1.1-1H17V2h-2.6C11.6 2 10 3.7 10 6.2V8H7.5v3.5H10V22h4V11.5h2.7L17 8z"/></svg></a>@else<span></span>@endif
                                <button type="button" class="gg-tm-more" @click="open = {{ $m->id }}" aria-haspopup="dialog">See More<span class="sr-only"> about {{ $m->name }}</span></button>
                            </div>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>
    </section>

    @foreach($members as $m)
        <div x-show="open === {{ $m->id }}" x-cloak x-transition.opacity class="gg-tm-modal" @click.self="open = null" role="dialog" aria-modal="true" aria-labelledby="member-{{ $m->id }}-name">
            <div class="gg-tm-dialog" @click.stop>
                <header><h2 id="member-{{ $m->id }}-name">{{ $m->name }}</h2><button type="button" @click="open = null" aria-label="Close">&times;</button></header>
                <div class="gg-tm-dialog-body">
                    <div class="gg-tm-dialog-img">@if($m->image)<x-picture :path="$m->image" sizes="280px" :alt="$m->name"/>@endif</div>
                    <div class="gg-tm-dialog-txt">@if(trim(strip_tags((string) $m->profile)) !== ''){!! \App\Support\Html::clean($m->profile) !!}@else<p>{{ $m->bio }}</p>@endif</div>
                </div>
            </div>
        </div>
    @endforeach

    @include('partials.gg.stats')
</div>
@endsection
