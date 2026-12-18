{{-- Package grid: the packages named in the section, in that order, three per row (gogreecetours.com tour-type pages). --}}
@php $list = collect($s['packages'] ?? [])->map(fn ($slug) => $packagesBySlug[$slug] ?? null)->filter()->values(); @endphp
@if($list->isNotEmpty())
<section class="gg-tgrid" aria-label="{{ $s['eyebrow'] ?? 'Packages' }}">
    <div class="gg-tgrid-in">
        @foreach($list as $package)@include('partials.gg.package-card', ['package' => $package, 'grid' => true])@endforeach
    </div>
</section>
@endif
