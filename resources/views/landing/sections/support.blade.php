{{-- "Enjoy Our Coach Tours With Round-the-Clock Support": text + tick list on the left, photo on the right (source: /coach-tours/). --}}
@php $supMedia = \App\Models\Media::forPath($s['image'] ?? null); @endphp
<section class="gg-tsup" aria-labelledby="tsup-title">
    <div class="gg-tsup-in">
        <div class="gg-tsup-txt">
            <h2 id="tsup-title">{{ $s['title'] ?? '' }}</h2>
            <p>{{ $s['text'] ?? '' }}</p>
            <h3>{{ $s['list_title'] ?? '' }}</h3>
            <ul>
                @foreach($s['list'] ?? [] as [$strong, $text])
                    <li><svg viewBox="0 0 512 512" aria-hidden="true"><path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm80 248c0 44-36 80-80 80s-80-36-80-80 36-80 80-80 80 36 80 80z"/></svg><span><strong>{{ $strong }}</strong> – {{ $text }}</span></li>
                @endforeach
            </ul>
            @if(! empty($s['button']))<button type="button" class="gg-btn" @click="$store.modal.show()">{{ $s['button'] }}</button>@endif
        </div>
        <div class="gg-tsup-img">@if($supMedia)<x-picture :path="$supMedia->path" sizes="(min-width: 1100px) 625px, 100vw" :alt="$s['title'] ?? ''"/>@endif</div>
    </div>
</section>
