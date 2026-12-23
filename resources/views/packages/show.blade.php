@extends('layouts.app')

{{-- Single package page, laid out from the owner's reference screenshot: photo hero (package photo, title, intro, survey card, trust
     pills), navy stats band (duration, price, people going), "Package itinerary" with tabs (Itinerary details, Tour highlights,
     Overnights, Package includes), a day-by-day timeline, the Enquire Now card, then the shared reviews, payments, partners and
     articles sections. Everything comes from the package record (title, summary/description, nights, price_from, TripBadges,
     itinerary, highlights, overnights, inclusions, exclusions, images, FAQs). Styles: .gg-pk* in resources/css/greece-home.css.
     Day photos: the day's own images, else the package gallery when it has 2 or more photos; with none the day is text only. --}}
@php
    use Illuminate\Support\Str;
    $nights = (int) $package->nights;
    $highlights = $package->highlightItems();
    $booked = preg_match('/\d+/', (string) (\App\Support\TripBadges::for($package->slug)['booked'] ?? ''), $bm) ? $bm[0] : null;
    $intro = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) ($package->description ?: $package->summary)))), 420);
    $gallery = $package->images->values();
    $tabs = array_filter([
        'itinerary' => $package->itinerary ? 'Itinerary Details' : null,
        'highlights' => $highlights ? 'Tour Highlights' : null,
        'overnights' => $package->overnights ? 'Overnights' : null,
        'includes' => ($package->inclusions || $package->exclusions) ? 'Package Includes' : null,
        'map' => $package->map_image ? 'Map' : null,
    ]);
    $currency = ['USD' => '$', 'EUR' => '€', 'GBP' => '£'][$package->currency ?? 'USD'] ?? '$';
@endphp
@section('solid_header', '1')
{{-- The hero photo is the largest thing on screen: start fetching it before the inline CSS has been read (speed, LCP). --}}
@if($package->coverPath() && ($heroMedia = \App\Models\Media::forPath($package->coverPath())))
    @push('head')
        <link rel="preload" as="image" imagesrcset="{{ $heroMedia->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
@section('content')
<div class="gg-page">
    <section class="gg-thero gg-thero--pk" aria-labelledby="pk-title">
        @if($package->coverPath())<x-picture :path="$package->coverPath()" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-thero-in">
            <svg class="gg-pk-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.6"/></svg>
            <h1 id="pk-title" class="gg-pk-h1">{{ $package->title }}</h1>
            @if($intro)<p class="gg-pk-intro">{{ $intro }}</p>@endif
            @if($package->is_sample)<p class="gg-thero-badge gg-thero-badge--gold">SAMPLE package: itinerary, inclusions and pricing are placeholders.</p>@endif
            <x-gg-quiz plain/>
            <ul class="gg-pk-trust">
                <li><strong>Trusted by <em>10,000+</em></strong> Luxury Travelers</li>
                <li><strong>Rated <em>{{ $site['google_rating'] ?? '4.9' }}/5</em> on Google</strong> &amp; Trip Advisor</li>
                <li><strong>Tailored Adventure</strong> for Over <em>10 Years</em></li>
            </ul>
        </div>
    </section>

    <section class="gg-pk-stats" aria-label="Trip at a glance">
        <div class="gg-pk-stat">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 6h24M12 42h24M14 6c0 10 6 12 10 18-4 6-10 8-10 18M34 6c0 10-6 12-10 18 4 6 10 8 10 18"/></svg>
            <span>Duration</span><strong>{{ $nights + 1 }} Days / {{ $nights }} Nights</strong>
        </div>
        @if($package->price_from)
            <div class="gg-pk-stat">
                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M8 8h16l16 16-14 14L8 24V8z"/><circle cx="16" cy="16" r="2.4"/><path d="M26 22c-1-2-5-2-5 1s5 2 5 5-4 3-5 1M23.5 19v1.5M23.5 29v1.5"/></svg>
                <span>Price</span><strong>{{ $currency }}{{ number_format($package->price_from) }}</strong>
            </div>
        @endif
        @if($booked)
            <div class="gg-pk-stat">
                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="24" cy="12" r="6"/><path d="M21 12l2 2 4-4M6 30l8-4 10 4 10-4 8 4M6 30l10 10 8-4 8 4 10-10"/></svg>
                <span>People going</span><strong>{{ $booked }}+ Booked</strong>
            </div>
        @endif
    </section>

    <section class="gg-pk" x-data="{ tab: '{{ array_key_first($tabs) }}' }" aria-labelledby="pk-itin">
        <div class="gg-pk-in">
            <h2 id="pk-itin" class="gg-pk-h2"><span>Package</span>Itinerary</h2>
            @if(count($tabs) > 1)
                <div class="gg-pk-tabs" role="tablist">
                    @foreach($tabs as $key => $label)
                        <button type="button" role="tab" @click="tab = '{{ $key }}'" :class="{ 'is-on': tab === '{{ $key }}' }" :aria-selected="tab === '{{ $key }}'">{{ $label }}</button>
                    @endforeach
                </div>
            @endif

            @if($package->itinerary)
                <div x-show="tab === 'itinerary'" role="tabpanel">
                    <h3 class="gg-pk-h3">Itinerary Details</h3>
                    <div class="gg-pk-days">
                        @foreach($package->itinerary as $day)
                            @php
                                $title = trim(preg_replace('/^day\s*\d+\s*[:.\-–—]?\s*/i', '', (string) ($day['title'] ?? '')));
                                $photo = ($day['images'][0] ?? null) ?: ($gallery[$loop->iteration]->path ?? null);
                                $lines = array_values(array_filter(preg_split('/\R+/', trim((string) ($day['body'] ?? ''))), fn ($l) => trim($l) !== ''));
                                $paras = [];
                                foreach ($lines as $l) {
                                    $l = trim($l);
                                    if ($paras && preg_match('/^driving time:?$/i', end($paras)['t']) && ! end($paras)['join']) { $paras[array_key_last($paras)]['t'] .= "\n".$l; $paras[array_key_last($paras)]['join'] = true; continue; }
                                    $paras[] = ['t' => $l, 'join' => false];
                                }
                            @endphp
                            <article class="gg-pk-day {{ $photo ? '' : 'no-photo' }}">
                                <div class="gg-pk-dlabel">Day {{ $loop->iteration }}</div>
                                @if($photo)<div class="gg-pk-dphoto"><x-picture :path="$photo" sizes="(min-width: 1100px) 560px, 100vw" alt="{{ $title }}"/></div>@endif
                                <div class="gg-pk-dtext">
                                    <h4>{{ $title }}</h4>
                                    @foreach($paras as $p)
                                        <p>@if(preg_match('/^Overnight\b(.*)$/s', $p['t'], $m))<strong>Overnight</strong>{{ $m[1] }}@else{!! nl2br(e($p['t'])) !!}@endif</p>
                                    @endforeach
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($highlights)
                <div x-show="tab === 'highlights'" x-cloak role="tabpanel">
                    <h3 class="gg-pk-h3">Tour Highlights</h3>
                    <div class="gg-pk-hls">
                        @foreach($highlights as $h)
                            @php
                                $ht = preg_match('/^day\s*(\d+)\s*[:.\-–—|]?\s*(.*)$/i', $h['title'], $hm) ? 'DAY '.$hm[1].' | '.$hm[2] : $h['title'];
                                $bullets = array_values(array_filter(array_map('trim', preg_split('/\R+/', $h['text']))));
                                $himgs = array_values(array_filter([$h['image'], $h['image2']]));
                            @endphp
                            <details class="gg-pk-hl" name="pk-hl" @if($loop->first) open @endif>
                                <summary><span>{{ $ht }}</span></summary>
                                <div class="gg-pk-hl-body {{ $himgs ? '' : 'no-photo' }}">
                                    @if($bullets)<ul>@foreach($bullets as $b)<li>{{ $b }}</li>@endforeach</ul>@endif
                                    @if($himgs)<div class="gg-pk-hl-photos">@foreach($himgs as $img)<div><x-picture :path="$img" sizes="(min-width: 1100px) 420px, 100vw" alt="{{ $ht }}"/></div>@endforeach</div>@endif
                                </div>
                            </details>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($package->overnights)
                <div x-show="tab === 'overnights'" x-cloak role="tabpanel">
                    <h3 class="gg-pk-h3">Accommodations</h3>
                    <div class="gg-pk-acc">
                        <div class="gg-pk-hl-body no-photo">
                            <div>
                                <p class="gg-pk-acc-h">Accommodations:</p>
                                <ul>@foreach($package->overnights as $o)<li>{{ $o['label'] ?? (($o['nights'] ?? 0).' '.Str::plural('night', (int) ($o['nights'] ?? 0)).' hotel accommodation in '.($o['place'] ?? '')) }}</li>@endforeach</ul>
                            </div>
                        </div>
                        <i class="gg-pk-acc-dot" aria-hidden="true"></i>
                    </div>
                </div>
            @endif

            @if($package->inclusions || $package->exclusions)
                @php
                    $groupLines = function (array $lines) {
                        $out = [];
                        foreach ($lines as $l) {
                            [$h, $t] = preg_match('/^([^:]{2,45}):\s+(.+)$/su', $l, $m) ? [$m[1], $m[2]] : ['', $l];
                            $out[$h][] = $t;
                        }
                        return $out;
                    };
                @endphp
                <div x-show="tab === 'includes'" x-cloak role="tabpanel">
                    @foreach(array_filter(['Package Includes' => $package->inclusions, 'Not Included' => $package->exclusions]) as $label => $lines)
                        <h3 class="gg-pk-h3 {{ $loop->first ? '' : 'gg-pk-h3--gap' }}">{{ $label }}</h3>
                        <div class="gg-pk-acc">
                            <div class="gg-pk-hl-body no-photo"><div>
                                @foreach($groupLines($lines) as $head => $items)
                                    @if($head !== '')<p class="gg-pk-acc-h">{{ $head }}:</p>@endif
                                    <ul>@foreach($items as $i)<li>{{ $i }}</li>@endforeach</ul>
                                @endforeach
                            </div></div>
                            <i class="gg-pk-acc-dot" aria-hidden="true"></i>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($package->map_image)
                <div x-show="tab === 'map'" x-cloak role="tabpanel">
                    <h3 class="gg-pk-h3">Map</h3>
                    <div class="gg-pk-map"><x-picture :path="$package->map_image" sizes="(min-width: 800px) 765px, 100vw" alt="Route map: {{ $package->title }}"/></div>
                </div>
            @endif

            @if($package->faqs->isNotEmpty())
                <div class="gg-pk-faq">
                    <h3 class="gg-pk-h3">Questions about this trip</h3>
                    <div class="mt-4 space-y-3">@foreach($package->faqs as $f)<x-faq-item :question="$f->question">{{ $f->answer }}</x-faq-item>@endforeach</div>
                </div>
            @endif
        </div>
    </section>

    <section class="gg-pk-enq" id="enquire" aria-labelledby="pk-enq">
        <div class="gg-pk-enq-card">
            <h2 id="pk-enq">Enquire Now</h2>
            <p>Check availability and start your booking…</p>
            <div class="gg-pk-enq-form"><x-enquiry-form form-id="package" form-name="package_quote" :package="$package" :extras="true" submit-label="Submit Enquiry"/></div>
        </div>
    </section>

    @if($related->isNotEmpty())
    <section class="gg-pk-more" aria-labelledby="pk-more">
        <h2 id="pk-more">You Might Also Like</h2>
        <p>More {{ $package->tourType?->name ?? '' }} packages to explore.</p>
        <div class="gg-tgrid-in">
            @foreach($related as $other)@include('partials.gg.package-card', ['package' => $other, 'grid' => true])@endforeach
        </div>
    </section>
    @endif

    @include('partials.gg.reviews')
    @include('partials.gg.payments')
    @include('partials.gg.partners')
    @include('partials.gg.articles')
</div>
@endsection
