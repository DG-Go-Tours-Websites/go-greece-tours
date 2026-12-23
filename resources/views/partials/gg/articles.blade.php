@php $img = fn (string $n) => asset('images/home/'.$n.'.webp'); @endphp
@php
$articles = [
    ['article-1', 'The Benefits of Group Travel: Why a Greece Coach Tour is the Ultimate Value'],
    ['article-2', 'Self-Drive vs. Private Driver in Greece: Which is Right for Your Trip?'],
    ['article-3', '7 Common Mistakes Tourists Make When Driving in Greece (And How to Avoid Them)'],
];
@endphp
{{-- Articles --}}
<section class="gg-sec" aria-labelledby="art-title">
    <div class="gg-wrap gg-art-in">
        <h2 id="art-title" style="margin:0;font:500 40px/44px var(--gg-serif);color:var(--gg-navy)">Our Articles</h2>
        <div class="gg-art-grid">
            @foreach($articles as $k => [$ph, $title])
                @php $post = $posts->firstWhere('title', $title) ?? $posts->get($k); @endphp
                <article class="gg-art">
                    <a class="gg-art-img" href="{{ $post ? route('blog.show', $post->slug) : route('blog.index') }}" style="background-image:url('{{ $img($ph) }}')" aria-label="{{ $title }}"></a>
                    <div class="gg-art-body">
                        <ul class="gg-art-meta">
                            <li><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 12V4h8l10 10-8 8zM7 7.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/></svg>Uncategorized</li>
                            <li><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 3h2v2h10V3h2v2h2v16H3V5h2zm-0 6v10h14V9z"/></svg>{{ ($post?->published_at ?? now())->format('F j, Y') }}</li>
                        </ul>
                        <h3><a href="{{ $post ? route('blog.show', $post->slug) : route('blog.index') }}">{{ $title }}</a></h3>
                        <hr>
                        <a class="gg-art-read" href="{{ $post ? route('blog.show', $post->slug) : route('blog.index') }}"><span>Read Article</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 12h17M14 6l6 6-6 6"/></svg></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
