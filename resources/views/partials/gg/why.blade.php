@php
    $img = fn (string $n) => asset('images/home/'.$n.'.webp');
    $why = [
        ['Curated Journeys', 'Every tour showcases Greece’s best, from hidden gems to iconic landmarks.', 'why-2'],
        ['Hassle-Free Travel', 'From transport to meals, we handle all the details for a smooth and stress-free experience.', 'why-3'],
        ['Local Insights', 'Our guides offer authentic tips, cultural insights, and local experiences for a richer journey.', 'why-4'],
        ['Memories to Last', 'Enjoy breathtaking landscapes and thrilling activities that create moments you’ll remember.', 'why-5'],
        ['Tailored for You', 'We offer packages to suit every style—luxury, adventure, or budget-friendly.', 'why-6'],
        ['7 Days Support', 'Our team is always available to assist you, ensuring a smooth and enjoyable trip.', 'why-1'],
    ];
@endphp
{{-- Why choose (home and About Us) --}}
<section class="gg-why" aria-labelledby="why-title">
    <div class="gg-why-l">
        <h2 id="why-title" style="margin:0;font:600 43px/51.6px var(--gg-serif);color:#fff;text-transform:capitalize;max-width:620px">Why Choose Go Greece Tours?</h2>
        <div class="gg-why-grid" data-gg-snap>
            @foreach($why as [$t, $d, $ic])
                <div class="gg-why-item"><img src="{{ $img($ic) }}" alt="" width="59" height="59" loading="lazy"><div><h3>{{ $t }}</h3><p>{{ $d }}</p></div></div>
            @endforeach
        </div>
    </div>
    <div class="gg-why-r" style="background-image:url('{{ $img('why-photo') }}')" role="img" aria-label="The harbor and old town of Parga on the Ionian coast"></div>
</section>
