{{-- Photo strip with place names ("Discover the Best of Greece"), endless auto-scroll (partials/ggt/marquee). --}}
<section class="bg-white py-16 lg:py-24" aria-labelledby="gl-{{ $n }}">
    <div class="container-x">
        @include('partials.ggt.heading', ['id' => "gl-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
    </div>
    {{-- some source photos are broken on gogreecetours.com: fall back to the home page's photo of the same place --}}
    @php
        $fallback = [];
        $items = collect($s['items'] ?? [])->map(fn ($i) => [$i[0] ?: (isset($fallback[$i[1]]) ? \App\Models\Media::byStem($fallback[$i[1]])?->path : null), $i[1]])->all();
    @endphp
    @include('partials.ggt.marquee', ['items' => $items])
</section>
