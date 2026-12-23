@extends('layouts.app')

{{-- Packages: the same photo hero + survey card as the other pages (.gg-thero), a filter bar, the package cards in the 3-column
     grid used on the tour-type pages (partials/gg/package-card, grid), then the shared stats, reviews, payments, partners and
     articles sections. Styles: .gg-thero* and .gg-pkf* in resources/css/greece-home.css. --}}
@php
    $heroImg = ($type?->image) ?: $types->first(fn ($t) => $t->image)?->image;
    $heroMedia = $heroImg ? null : \App\Models\Media::where('original_name', 'src:2026/03/hero-image-26-scaled.webp')->first();
    $heroPath = $heroImg ?: $heroMedia?->path;
@endphp
@section('solid_header', '1')
@section('content')
<div class="gg-page">
    <section class="gg-thero gg-thero--pkgs" aria-labelledby="pkgs-title">
        @if($heroPath)<x-picture :path="$heroPath" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-thero-in">
            <h1 id="pkgs-title" class="gg-faq-h1">Greece Tour Packages</h1>
            <p class="gg-thero-sub gg-faq-sub">Self drive, chauffeur driven and coach tours. Filter by tour type or destination, then ask for a quote.</p>
            <p class="gg-thero-badge gg-thero-badge--gold">Complete the survey below for exclusive access to our top package deals</p>
            <x-gg-quiz plain/>
        </div>
    </section>

    <section class="gg-pkf" aria-label="Filter packages">
        <form method="GET" action="{{ route('packages.index') }}" class="gg-pkf-in">
            <div class="gg-pkf-field">
                <label for="f-type">Tour type</label>
                <select id="f-type" name="type" class="field-input">
                    <option value="">All tour types</option>
                    @foreach($types as $t)<option value="{{ $t->slug }}" @selected($type?->id === $t->id)>{{ $t->name }}</option>@endforeach
                </select>
            </div>
            <div class="gg-pkf-field">
                <label for="f-dest">Destination</label>
                <select id="f-dest" name="destination" class="field-input">
                    <option value="">All destinations</option>
                    @foreach($destinations as $d)<option value="{{ $d->slug }}" @selected($dest?->id === $d->id)>{{ $d->name }}</option>@endforeach
                </select>
            </div>
            <div class="gg-pkf-actions">
                <button class="btn btn-primary" type="submit">Filter</button>
                @if($type || $dest)<a class="btn btn-outline-blue" href="{{ route('packages.index') }}">Reset</a>@endif
            </div>
        </form>
        <p class="gg-pkf-count" role="status">{{ $packages->count() }} {{ \Illuminate\Support\Str::plural('package', $packages->count()) }} found</p>
    </section>

    <section class="gg-tgrid gg-tgrid--pkgs" aria-label="Packages">
        @if($packages->isEmpty())
            <div class="gg-pkf-empty">
                <p><strong>No packages match those filters yet.</strong></p>
                <p>We build trips to order, so tell us what you have in mind.</p>
                <x-button class="mt-5" @click="$store.modal.show()">Ask for a custom quote</x-button>
            </div>
        @else
            <div class="gg-tgrid-in">
                @foreach($packages as $package)@include('partials.gg.package-card', ['package' => $package, 'grid' => true])@endforeach
            </div>
        @endif
    </section>

    @include('partials.gg.stats')
    @include('partials.gg.reviews')
    @include('partials.gg.payments')
    @include('partials.gg.partners')
    @include('partials.gg.articles')
</div>
@endsection
