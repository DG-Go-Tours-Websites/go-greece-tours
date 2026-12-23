@php $img = fn (string $n) => asset('images/home/'.$n.'.webp'); @endphp
{{-- Stats band --}}
<section class="gg-stats" style="background-image:url('{{ $img('stats-bg') }}')" aria-labelledby="stats-title">
    <div class="gg-wrap gg-stats-in">
        <img src="{{ $img('stats-icon') }}" alt="" width="114" height="142" loading="lazy">
        <h2 id="stats-title" style="margin:20px 0;font:600 40px/48px var(--gg-serif);color:#fff;width:677px;max-width:100%">Embark on Your Next Adventure<br>Book Your Dream Tour Today!</h2>
        <div class="gg-stats-grid">
            @foreach([['214', 'Greece<br>Locations'], ['149', 'Private<br>Tours'], ['12', 'Personal Advisors'], ['7', 'Days<br>Support']] as [$num, $label])
                <div class="gg-stats-box"><h3 style="margin:0;font:700 49px/58.8px var(--gg-sans);color:#fff" data-count-to="{{ $num }}">{{ $num }}</h3><p class="gg-sl" @if($num === '7') style="text-transform:none" @endif>{!! $label !!}</p></div>
            @endforeach
        </div>
        <button type="button" class="gg-btn gg-btn-275" @click="$store.modal.show()">Get Quote Now!</button>
    </div>
</section>
