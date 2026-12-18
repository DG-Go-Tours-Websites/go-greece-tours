@php $img = fn (string $n) => asset('images/home/'.$n.'.webp'); @endphp
@php $partners = range(1, 9); @endphp
{{-- Partners --}}
<section class="gg-partners" aria-labelledby="partners-title">
    <img src="{{ $img('partners-icon') }}" alt="" width="67" height="76" loading="lazy" style="margin-top:0">
    <h2 id="partners-title" style="margin:0;font:600 43px/51.6px var(--gg-serif);color:#fff">Our Partners</h2>
    <div class="gg-marquee" aria-hidden="true"><div class="gg-marquee-track">@for($r = 0; $r < 2; $r++)@foreach($partners as $p)<img src="{{ $img('partner-'.$p) }}" alt="" height="77" loading="lazy">@endforeach @endfor</div></div>
</section>
