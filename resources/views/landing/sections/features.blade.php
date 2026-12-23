{{-- Four short promises in a row under the hero (source: a 4-slide carousel with line icons). Icons are fixed in order: map, route, globe, camera. --}}
@php
    $icons = [
        '<path d="M3 6.5l6-2.5 6 2.5 6-2.5v13.5l-6 2.5-6-2.5-6 2.5zM9 4v13.5M15 6.5V20"/><path d="M5.5 9l2 1.5M5.5 11.5l2 1.5M17 12l2 1.5"/>',
        '<path d="M6 11c-2.2-2.5-3-4-3-5.5a3 3 0 0 1 6 0c0 1.5-.8 3-3 5.5zM18 21c-2.2-2.5-3-4-3-5.5a3 3 0 0 1 6 0c0 1.5-.8 3-3 5.5z"/><circle cx="6" cy="5.5" r="1"/><circle cx="18" cy="15.5" r="1"/><path d="M6 14.5c0 2.5 2 3 4 3s2 2.5 0 2.5-3.5-.5-3.5 1M12 8c3 0 6 .5 6 3" stroke-dasharray="1.5 2"/>',
        '<circle cx="12" cy="12" r="9.5"/><path d="M3 10c3 0 3 2 5 2s1-3 3-3 1-3 0-5.5M21 13c-3 0-3 1.5-4.5 1.5S14 17 15 21M8 20c1-2 3-2.5 3-4.5"/>',
        '<path d="M3 7h4l1.5-2.5h7L17 7h4v12H3z"/><circle cx="12" cy="13" r="4"/><circle cx="12" cy="13" r="1.6"/><path d="M5 10h1.5"/>',
    ];
@endphp
<section class="gg-ts{{ ($about ?? false) ? ' gg-ts--about' : '' }}{{ in_array($page->key ?? null, ['tour-self-drive', 'tour-chauffeur-driven', 'tour-coach-tours'], true) ? ' gg-ts--no-phone' : '' }}" aria-label="Why travel with us">
    <div class="gg-ts-in" @if($about ?? false) data-gg-snap @endif>
        @foreach($s['items'] ?? [] as $k => [, $title, $text])
            <div class="gg-ts-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$k % 4] !!}</svg>
                <div><h4>{{ $title }}</h4><p>{{ $text }}</p></div>
            </div>
        @endforeach
    </div>
</section>
