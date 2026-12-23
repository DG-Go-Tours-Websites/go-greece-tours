@extends('layouts.app')

{{-- Blog (/blogs): photo hero with the survey card (wording and photo supplied by the owner), then a card per article
     (photo, category, date, title, Read more). Styles: .gg-thero--blog in resources/css/greece-home.css. --}}
@php $hero = \App\Models\Media::where('original_name', 'owner:blogs-hero.png')->first(); @endphp
@section('solid_header', '1')
@section('content')
<div class="gg-page">
    <section class="gg-thero gg-thero--about gg-thero--blog" aria-labelledby="blog-title">
        @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-thero-in">
            <h1 id="blog-title" class="gg-faq-h1">Blogs</h1>
            <p class="gg-thero-sub gg-faq-sub">Explore expert travel tips, destination guides, and inspiration for your unforgettable Greek getaway.</p>
            <p class="gg-thero-badge gg-thero-badge--gold">Complete the survey below for exclusive access to our top package deals</p>
            <x-gg-quiz plain/>
        </div>
    </section>

    <section class="gg-bl" aria-label="Articles">
        @if($posts->isEmpty())
            <p class="text-center text-ink-soft">No posts yet.</p>
        @else
            <div class="gg-bl-grid">
                @foreach($posts as $p)
                    <article class="gg-bl-card">
                        <a href="{{ route('blog.show', $p->slug) }}" class="gg-bl-img" tabindex="-1" aria-hidden="true">
                            @if($p->image)<x-picture :path="$p->image" alt="" sizes="(min-width: 1100px) 410px, (min-width: 640px) 50vw, 100vw"/>@endif
                        </a>
                        <div class="gg-bl-body">
                            <p class="gg-bl-meta">
                                <span><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 12.2V4a1 1 0 0 1 1-1h8.2a1 1 0 0 1 .7.3l8 8a1 1 0 0 1 0 1.4l-7.6 7.6a1 1 0 0 1-1.4 0l-8-8a1 1 0 0 1-.3-.7zM7.5 6.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/></svg>{{ $p->category ?: 'Uncategorized' }}</span>
                                <i aria-hidden="true"></i>
                                <span><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v3H3V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zM3 11h18v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>{{ $p->published_at?->format('F j, Y') }}</span>
                            </p>
                            <h2><a href="{{ route('blog.show', $p->slug) }}">{{ $p->title }}</a></h2>
                            <hr>
                            <a href="{{ route('blog.show', $p->slug) }}" class="gg-bl-more">Read article <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h17M14 6l6 6-6 6"/></svg><span class="sr-only">: {{ $p->title }}</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    @include('partials.gg.stats')
</div>
@endsection
