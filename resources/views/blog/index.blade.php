{{-- Blog (/blog): survey hero, then a card per article (category, date, title, Read more), as on gogreecetours.com/blog. --}}
@extends('layouts.inner', ['sidebar' => false])

@section('main')
    <h1 class="sr-only">Greece Travel Blog</h1>
    @if($posts->isEmpty())
        <p class="text-ink-soft">No posts yet.</p>
    @else
        <div class="mx-auto grid max-w-6xl gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $p)
                <article class="group flex flex-col overflow-hidden rounded-lg border border-brand-sky bg-white shadow-card">
                    <a href="{{ route('blog.show', $p->slug) }}" class="block aspect-[16/10] overflow-hidden bg-brand-sky-light" tabindex="-1" aria-hidden="true">
                        @if($p->image)<x-picture :path="$p->image" alt="" sizes="(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif
                    </a>
                    <div class="flex flex-1 flex-col p-6">
                        <p class="text-sm text-ink-soft">{{ $p->category ?: 'Uncategorized' }} &middot; {{ $p->published_at?->format('F j, Y') }}</p>
                        <h2 class="mt-3 text-xl font-bold leading-snug"><a href="{{ route('blog.show', $p->slug) }}" class="hover:text-brand-blue">{{ $p->title }}</a></h2>
                        <a href="{{ route('blog.show', $p->slug) }}" class="btn btn-primary btn-sm mt-6 self-start">Read more <span class="sr-only">: {{ $p->title }}</span></a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
