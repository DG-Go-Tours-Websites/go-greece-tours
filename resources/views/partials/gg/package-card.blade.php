{{-- Package card of the home sliders (gogreecetours.com): photo, "Custom built itinerary", title (+ price), inclusions, More Info, Get Free Quote. --}}
@php
    $cover = $package->coverPath();
    $inc = $inclusions[$package->tourType?->slug] ?? ['Rental Car', 'Flexible Pace', '3-4 Star Hotels', 'Curated Activities'];
    $fmt = fn ($n) => '$'.number_format((float) $n);
@endphp
<article class="gg-card">
    <a href="{{ $package->url() }}" class="gg-card-img" tabindex="-1" aria-hidden="true">
        <x-picture :path="$cover" :alt="$package->title" sizes="392px" class="absolute inset-0 h-full w-full object-cover"/>
    </a>
    <div class="gg-card-body">
        <div class="gg-card-it"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="4.5" width="18" height="16" rx="1.5"/><path d="M3 9h18M8 2.5v4M16 2.5v4M7 13h2M11 13h2M15 13h2M7 16.5h2M11 16.5h2"/></svg>Custom built itinerary</div>
        <div class="gg-card-title">
            <a href="{{ $package->url() }}">{{ $package->title }}</a>
            @if($package->price_from)
                <div class="gg-card-price">@if($package->price_was && (float) $package->price_was > (float) $package->price_from)<s>From {{ $fmt($package->price_was) }}</s>@endif<b>{{ $fmt($package->price_from) }}</b></div>
            @endif
        </div>
        <div class="gg-card-rev"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3 6.5 7 .8-5.2 4.8 1.4 7L12 17.6 5.8 21l1.4-7L2 9.3l7-.8z"/></svg><a href="{{ route('testimonials') }}">Customer Reviews</a></div>
        <h6>Package Inclusions:</h6>
        <ul>@foreach($inc as $i)<li>{{ $i }}</li>@endforeach</ul>
        <a href="{{ $package->url() }}" class="gg-card-more">More Info <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 12h17M14 6l6 6-6 6"/></svg></a>
        <button type="button" class="gg-btn" data-title="Get a quote: {{ $package->title }}" @click="$store.modal.show({form:'package_quote', packageId: {{ $package->id }}, ...$el.dataset})">Get Free Quote</button>
    </div>
</article>
