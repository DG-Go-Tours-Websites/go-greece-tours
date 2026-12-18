{{-- Reviews --}}
<section class="gg-rev gg-sec" aria-labelledby="rev-title">
    <div class="gg-wrap">
        <div class="gg-rev-head">
            <div>
                <h2 id="rev-title" style="margin:0 0 20px;font:600 48px/52.8px var(--gg-serif);color:#003049">What Our Explorers Say</h2>
                <p>Discover the unforgettable experiences of our satisfied travellers who have explored the very best of Greece with our expertly crafted itineraries.</p>
            </div>
            @php $gr = (float) ($site['google_rating'] ?? 0); $gurl = trim($site['google_reviews_url'] ?? ''); $gtag = $gurl ? 'a' : 'div'; @endphp
            @if(($site['google_rating_enabled'] ?? '0') === '1' && $gr >= 1 && $gr <= 5)
                <{{ $gtag }} @if($gurl) href="{{ $gurl }}" target="_blank" rel="noopener" @endif class="gg-rev-badge"><b>{{ rtrim(rtrim(number_format($gr, 1), '0'), '.') }}</b><span><span class="st">★★★★★</span><span class="t">Excellent Rated</span><span class="s">{{ rtrim($site["google_reviews_count"] ?? "207", "+") }}+ verified reviews<span class="sr-only"> Excellent reviews on Google</span></span></span></{{ $gtag }}>
            @endif
        </div>
        <div class="gg-rev-row" data-gg-slider data-per="3" data-gap="25" style="display:block;padding:10px">
            <div data-gg-vp style="overflow:hidden"><div class="gg-car-track" data-gg-track style="gap:0">
                @foreach($testimonials->take(9) as $t)
                    <div class="gg-car-slide" style="margin-right:25px"><div class="gg-rev-card" style="height:100%"><div>
                        <div class="gg-rev-top"><h3>{{ $t->name }}</h3><span class="stars" aria-label="5 out of 5">★★★★★</span></div>
                        <p>{{ $t->quote }}</p>
                    </div></div></div>
                @endforeach
            </div></div>
        </div>
    </div>
</section>
