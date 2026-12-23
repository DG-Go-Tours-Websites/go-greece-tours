{{-- "Why Choose Our Coach Vacations?": four navy cards (source: /coach-tours/, after Special Offers). --}}
<section class="gg-twhy" aria-labelledby="twhy-title">
    <div class="gg-twhy-in">
        <h2 id="twhy-title">{{ $s['title'] ?? '' }}</h2>
        <div class="gg-twhy-grid" data-gg-snap>
            @foreach($s['items'] ?? [] as [$title, $text])
                <div class="gg-twhy-card">
                    <h3>{!! nl2br(e(preg_replace('/^(24\/7|Seamless) /', "$1\n", $title))) !!}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
