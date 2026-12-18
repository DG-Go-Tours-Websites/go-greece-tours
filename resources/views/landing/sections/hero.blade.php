{{-- Tour-type hero (gogreecetours.com/self-drive/): photo with a light blue wash, uppercase title, red badge, survey line and the plain white survey card. --}}
@php $heroMedia = \App\Models\Media::forPath($s['image'] ?? null); @endphp
@if($heroMedia)
    @push('head')
        <link rel="preload" as="image" href="{{ $heroMedia->url(1280) }}" imagesrcset="{{ $heroMedia->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
<section class="gg-thero" aria-labelledby="hero-title">
    @if($heroMedia)<x-picture :path="$heroMedia->path" priority hires sizes="100vw" alt=""/>@endif
    <div class="gg-thero-in">
        <h1 id="hero-title">{{ $s['title'] ?? '' }}</h1>
        @if(! empty($s['accent']))<p class="gg-thero-badge">{{ $s['accent'] }}</p>@endif
        <p class="gg-thero-sub">Complete the Survey Below for Exclusive Access to Our Top Package Deals</p>
        <x-gg-quiz plain/>
    </div>
</section>
