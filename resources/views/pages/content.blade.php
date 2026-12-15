{{-- Content pages copied from gogreecetours.com (England, Wales, Private Escorted, Discover Greece, the older itinerary
     pages ...): survey hero, the page text, then the packages the source page lists. Edit in Admin > Pages. --}}
@extends('layouts.inner', ['heroTitle' => $hero[0] ?? 'Find the best value vacation', 'heroAccent' => $hero[1] ?? 'Trip To Greece'])

@section('main')
    <h1 class="text-3xl font-extrabold leading-tight text-brand-blue sm:text-4xl">{{ $h1 ?? $page->title }}</h1>
    <div class="ggt-prose mt-6">{!! $content !!}</div>
    <p class="mt-10"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Free Quote</button></p>
@endsection

@section('after')
    @if($packages->isNotEmpty())
        <section class="bg-brand-sky-light py-16" aria-labelledby="page-pkgs">
            <div class="container-x">
                @include('partials.ggt.heading', ['id' => 'page-pkgs', 'eyebrow' => 'Signature Journeys', 'title' => 'Our most-loved', 'accent' => 'Journeys'])
                <div class="mx-auto mt-10 grid max-w-6xl gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($packages as $p)<x-ggt-trip-card :package="$p"/>@endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
