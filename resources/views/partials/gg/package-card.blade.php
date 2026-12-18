{{-- Package card of the home sliders and (with $grid) of the tour-type page grids (gogreecetours.com): photo, "Custom built itinerary", title (+ price), inclusions, More Info, Get Free Quote. --}}
@php
    $cover = $package->coverPath();
    $inc = $inclusions[$package->tourType?->slug] ?? ['Rental Car', 'Flexible Pace', '3-4 Star Hotels', 'Curated Activities'];
    $fmt = fn ($n) => '$'.number_format((float) $n);
    $grid = $grid ?? false;
    $badge = \App\Support\TripBadges::for($package->slug);
    if (! $grid) { $badge = array_intersect_key($badge, ['off' => 1]); }
@endphp
<article class="gg-card {{ $grid ? 'gg-card--grid' : '' }}">
    <a href="{{ $package->url() }}" class="gg-card-img" tabindex="-1" aria-hidden="true">
        <x-picture :path="$cover" :alt="$package->title" sizes="392px" class="absolute inset-0 h-full w-full object-cover"/>
        @if(! empty($badge['off']))<span class="gg-card-off"><svg viewBox="1.5 831.6 21 20.1" fill="currentColor" aria-hidden="true"><path d="M22.22 841.05L19.66 839.10L20.59 836.03Q20.69 835.72 20.50 835.43Q20.40 835.31 20.26 835.23Q20.11 835.14 19.97 835.14L16.73 835.10L15.67 832.05Q15.60 831.74 15.24 831.62Q15.10 831.57 14.93 831.59Q14.76 831.62 14.64 831.71L12 833.56L9.36 831.71Q9.24 831.62 9.07 831.59Q8.90 831.57 8.76 831.62Q8.45 831.71 8.33 832.05L7.27 835.10L4.06 835.14Q3.89 835.14 3.74 835.23Q3.60 835.31 3.50 835.43Q3.31 835.72 3.41 836.03L4.34 839.10L1.78 841.05Q1.51 841.26 1.51 841.61Q1.51 841.96 1.78 842.15L4.34 844.10L3.41 847.17Q3.31 847.48 3.50 847.77Q3.70 848.06 4.06 848.06L7.27 848.13L8.33 851.18Q8.45 851.51 8.76 851.58Q8.90 851.63 9.07 851.62Q9.24 851.61 9.36 851.51L12 849.66L14.64 851.51Q14.83 851.63 15.02 851.63Q15.10 851.63 15.24 851.58Q15.55 851.51 15.67 851.18L16.73 848.13L19.94 848.06Q20.33 848.06 20.51 847.77Q20.69 847.48 20.59 847.17L19.66 844.10L22.22 842.15Q22.34 842.06 22.43 841.91Q22.51 841.77 22.51 841.60Q22.51 841.29 22.22 841.05M7.80 842.08Q7.34 841.82 7.13 841.53Q6.84 841.14 6.74 840.78Q6.60 840.35 6.60 839.90Q6.60 839.44 6.72 839.02Q6.84 838.60 7.13 838.24Q7.34 837.93 7.80 837.69Q8.26 837.50 8.77 837.50Q9.29 837.50 9.74 837.69Q10.15 837.86 10.42 838.24Q10.68 838.53 10.81 839.01Q10.94 839.49 10.94 839.90Q10.94 840.30 10.81 840.77Q10.68 841.24 10.44 841.53Q10.20 841.82 9.74 842.08Q9.38 842.27 8.78 842.27Q8.26 842.27 7.80 842.08M15.50 837.62L10.06 845.56Q9.67 845.63 9.30 845.63Q8.93 845.63 8.50 845.56L13.94 837.62Q14.30 837.54 14.74 837.54Q15.07 837.54 15.50 837.62M17.26 844.22Q17.16 844.62 16.87 844.96Q16.58 845.30 16.18 845.51Q15.82 845.70 15.22 845.70Q14.62 845.70 14.26 845.51Q13.82 845.30 13.58 845.01Q13.34 844.72 13.20 844.23Q13.06 843.74 13.06 843.33Q13.06 842.92 13.20 842.43Q13.34 841.94 13.58 841.67Q13.87 841.31 14.26 841.14Q14.66 840.93 15.23 840.93Q15.79 840.93 16.18 841.14Q16.54 841.29 16.87 841.67Q17.16 842.03 17.28 842.45Q17.40 842.87 17.40 843.33Q17.40 843.78 17.26 844.22M9.38 840.86Q9.58 840.47 9.58 839.87Q9.58 839.27 9.38 838.92Q9.19 838.58 8.78 838.58Q8.38 838.58 8.18 838.92Q7.99 839.27 7.99 839.90Q7.99 840.42 8.18 840.86Q8.38 841.22 8.77 841.22Q9.17 841.22 9.38 840.86M15.22 842.01Q14.83 842.01 14.63 842.38Q14.42 842.75 14.42 843.33Q14.42 843.90 14.62 844.28Q14.81 844.65 15.23 844.65Q15.65 844.65 15.83 844.31Q16.01 843.98 16.01 843.33Q16.01 842.68 15.83 842.34Q15.65 842.01 15.22 842.01"/></svg><span>{{ $badge['off'] }}</span></span>@endif
        @if(! empty($badge['booked']))<span class="gg-card-pill">{{ $badge['booked'] }}</span>@endif
    </a>
    <div class="gg-card-body">
        <div class="gg-card-it"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="4.5" width="18" height="16" rx="1.5"/><path d="M3 9h18M8 2.5v4M16 2.5v4M7 13h2M11 13h2M15 13h2M7 16.5h2M11 16.5h2"/></svg>Custom built itinerary</div>
        <div class="gg-card-title">
            <a href="{{ $package->url() }}">{{ $package->title }}</a>
            @if($package->price_from)
                <div class="gg-card-price">@if($package->price_was && (float) $package->price_was > (float) $package->price_from)<s>From {{ $fmt($package->price_was) }}</s>@endif<b>{{ $fmt($package->price_from) }}</b></div>
            @endif
        </div>
        <div class="gg-card-rev"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3 6.5 7 .8-5.2 4.8 1.4 7L12 17.6 5.8 21l1.4-7L2 9.3l7-.8z"/></svg>@if(! empty($badge['reviews']))<span>{{ $badge['reviews'] }} Customer Reviews</span>@else<a href="{{ route('testimonials') }}">Customer Reviews</a>@endif</div>
        <h6>Package Inclusions:</h6>
        <ul>@foreach($inc as $i)<li>{{ $i }}</li>@endforeach</ul>
        <a href="{{ $package->url() }}" class="gg-card-more">More Info <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 12h17M14 6l6 6-6 6"/></svg></a>
        <button type="button" class="gg-btn" data-title="Get a quote: {{ $package->title }}" @click="$store.modal.show({form:'package_quote', packageId: {{ $package->id }}, ...$el.dataset})">Get Free Quote</button>
    </div>
</article>
