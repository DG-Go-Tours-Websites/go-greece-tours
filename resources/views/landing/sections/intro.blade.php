{{-- Photo left, heading + text + red button right, on the pale blue band (gogreecetours.com tour-type pages). --}}
@php $introMedia = \App\Models\Media::forPath($s['image'] ?? null); @endphp
<section class="gg-tintro{{ ($page->key ?? null) === 'tour-chauffeur-driven' ? ' gg-tintro--short-phone' : '' }}{{ in_array($page->key ?? null, ['tour-self-drive', 'tour-chauffeur-driven', 'tour-coach-tours'], true) ? ' gg-tintro--center-phone' : '' }}" aria-labelledby="intro-{{ $n }}">
    <div class="gg-tintro-in">
        @if($introMedia)<div class="gg-tintro-img"><x-picture :path="$introMedia->path" sizes="(min-width: 1100px) 625px, 100vw" :alt="$s['title'] ?? ''"/></div>@else<div></div>@endif
        <div class="gg-tintro-txt">
            <h2 id="intro-{{ $n }}">{{ $s['title'] ?? '' }}</h2>
            @foreach($s['paras'] ?? [] as $para)<p>{{ $para }}</p>@endforeach
            @if(! empty($s['button']))<button type="button" class="gg-btn" @click="$store.modal.show()">{{ $s['button'] }}</button>@endif
        </div>
    </div>
</section>
