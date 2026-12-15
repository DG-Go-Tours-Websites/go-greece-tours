@extends('layouts.app')

{{-- Home page of gogreecetours.com, measured at 1440px (2026-12-15). Section order as on the source: hero + survey, ticker, Explore Greece,
     Special Offers, Three Ways To Travel, Why Choose, three package sliders, stats band, reviews, payments, gallery, partners, articles.
     Styles: resources/css/greece-home.css (.gg-*). Not copied: the source's per-card "people booked" / "customer reviews" counters (no data behind them)
     and its New Zealand ticker text. --}}
@php
    $img = fn (string $n) => asset('images/home/'.$n.'.webp');
    $byType = $packages->groupBy(fn ($p) => $p->tourType?->slug);
    $inclusions = [
        'self-drive' => ['Rental Car', 'Flexible Pace', '3-4 Star Hotels', 'Curated Activities'],
        'chauffeur-driven' => ['Private Driver', 'Flexible Pace', '3-4 Star Hotels', 'Curated Activities'],
        'coach-tours' => ['Coach Transport', 'Expert Guide', '3-4 Star Hotels', 'Curated Activities'],
    ];
    $rows = [
        ['self-drive', 'Self-Drive Tours Packages', 'Enjoy Freedom & Flexibility', 'side-self-drive', 'side-icon-self-drive', 'gg-pk', false],
        ['chauffeur-driven', 'Chauffeur Driven Packages', 'Enjoy Comfort & Luxury', 'side-chauffeur', 'side-icon-chauffeur', 'gg-pk is-white', true],
        ['coach-tours', 'Coach Tours Packages', 'Relax & Explore with Others', 'side-coach', 'side-icon-coach', 'gg-pk', false],
    ];
    $ways = [
        ['self-drive', 'Self Drive', 'way-self-drive', 'icon-self-drive', 'For independent travelers, our self-drive tours are the ideal choice. Enjoy a personalized itinerary, your own rental vehicle, and comfortable, pre-booked accommodations for a seamless Mediterranean adventure.'],
        ['chauffeur-driven', 'Chauffeur Driven', 'way-chauffeur', 'icon-chauffeur', 'For those who crave elevated comfort and luxury, our chauffeur-driven tours provide a stress-free way to explore Greece. Sit back, relax, and let your private driver navigate the scenic roads while we take care of every detail.'],
        ['coach-tours', 'Coach Tours', 'way-coach', 'icon-coach', 'Perfect for those who prefer to unwind, socialize, and let someone else take the wheel. Travel in comfort on air-conditioned coaches, with professional drivers and guides handling every detail of your Greek journey.'],
    ];
    $why = [
        ['Curated Journeys', 'Every tour showcases Greece’s best, from hidden gems to iconic landmarks.', 'why-2'],
        ['Hassle-Free Travel', 'From transport to meals, we handle all the details for a smooth and stress-free experience.', 'why-3'],
        ['Local Insights', 'Our guides offer authentic tips, cultural insights, and local experiences for a richer journey.', 'why-4'],
        ['Memories to Last', 'Enjoy breathtaking landscapes and thrilling activities that create moments you’ll remember.', 'why-5'],
        ['Tailored for You', 'We offer packages to suit every style—luxury, adventure, or budget-friendly.', 'why-6'],
        ['7 Days Support', 'Our team is always available to assist you, ensuring a smooth and enjoyable trip.', 'why-1'],
    ];
    $pay = [
        ['No More Payment Hassles', 'Each traveler pays individually online, so managing payments is easy and hassle-free.', 'pay-1'],
        ['Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere with ease and confidence.', 'pay-2'],
        ['Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly for your convenience.', 'pay-3'],
        ['Flexible Payment Options', 'Choose the best payment option for everyone, ensuring a smooth, flexible process.', 'pay-4'],
    ];
    $articles = [
        ['article-1', 'The Benefits of Group Travel: Why a Greece Coach Tour is the Ultimate Value'],
        ['article-2', 'Self-Drive vs. Private Driver in Greece: Which is Right for Your Trip?'],
        ['article-3', '7 Common Mistakes Tourists Make When Driving in Greece (And How to Avoid Them)'],
    ];
    $ticker = $packages->pluck('title')->take(14)->all();
    $partners = range(1, 9);
@endphp

@push('head')
    <link rel="preload" as="image" href="{{ $img('hero') }}" fetchpriority="high">
@endpush

@section('content')
<div class="gg-page">
    {{-- Hero --}}
    <section class="gg-hero" style="background-image:url('{{ $img('hero') }}')" aria-labelledby="hero-title">
        <div class="gg-hero-in">
            <div class="gg-hero-col">
                <p class="gg-eyebrow">120+ Locations Across Greece</p>
                <h1 id="hero-title">Discover Greece,<br><em>your</em> way.</h1>
                <p class="gg-hero-lead">Self‑drive, chauffeur‑driven, or guided coach — tailor‑made Greek itineraries with hand‑picked hotels, curated activities and a team on call every day of your trip.</p>
                <div class="gg-hero-rule" aria-hidden="true"></div>
                <div class="gg-hero-stats">
                    <div><h3>120+</h3><p>Greece<br>Locations</p></div>
                    <div><h3>89</h3><p>Private<br>Tours</p></div>
                    <div><h3>15</h3><p>Professional Guides</p></div>
                    <div><h3>182+</h3><p>Excellent<br>Reviews</p></div>
                </div>
            </div>
            <div class="gg-hero-col"><x-gg-quiz/></div>
        </div>
    </section>
    <div class="gg-ticker" aria-hidden="true"><div class="gg-ticker-track">@for($r = 0; $r < 2; $r++)@foreach($ticker as $t)<span>{{ $t }}</span>@endforeach @endfor</div></div>

    {{-- Explore Greece --}}
    <section class="gg-explore gg-sec" aria-labelledby="about-title">
        <div class="gg-wrap gg-explore-in">
            <div class="gg-explore-img" style="background-image:url('{{ $img('explore') }}')" role="img" aria-label="The Acropolis in Athens"></div>
            <div class="gg-explore-txt">
                <p class="gg-eyebrow">Explore Greece</p>
                <h2 id="about-title" class="gg-h2">Explore Greece: A World of Discovery Awaits</h2>
                <p class="gg-lead">A journey through Greece is more than a vacation; it’s an opportunity to immerse yourself in a land where ancient history, rich culture, and stunning Mediterranean landscapes come together. At GoGreeceTours, we believe every traveler deserves an experience that feels personal and inspiring. Our tours are designed to capture the true essence of this extraordinary country, creating memories you’ll carry long after your trip ends.</p>
                <button type="button" class="gg-btn gg-btn-275" @click="$store.modal.show()">Get Quote Now!</button>
            </div>
        </div>
    </section>

    {{-- Special offers --}}
    <section class="gg-sec" aria-labelledby="offer-title">
        <div class="gg-wrap">
            <div class="gg-offer-box">
                <div class="gg-offer-img" style="background-image:url('{{ asset('images/home/offer.webp') }}')"><img src="{{ $img('offer-badge') }}" alt="" width="160" height="160"></div>
                <div class="gg-offer-txt">
                    <h2 id="offer-title" style="margin:0;font:600 40px/48px var(--gg-serif);color:#fff">Special Offers for All Travelers</h2>
                    <p>Save up to $1,000 on your Greece tour! Contact our travel specialists today to find out how and secure your dream Mediterranean vacation. It’s time to explore Greece!</p>
                    <button type="button" class="gg-btn" data-title="Get $1,000 off your Greece trip" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Offer Now!</button>
                </div>
            </div>
        </div>
    </section>

    {{-- Three ways to travel --}}
    <section class="gg-sec" aria-labelledby="ways-title">
        <div class="gg-wrap gg-ways-in">
            <p class="gg-eyebrow">Three Ways To Travel</p>
            <h2 id="ways-title" class="gg-h2">The Perfect Way to Explore Greece</h2>
            <p class="gg-lead">At GoGreeceTours, we offer three incredible ways to experience the ancient beauty and rich culture of Greece, making it easy for you and your loved ones to travel your way:</p>
            <div class="gg-ways-grid">
                @foreach($ways as [$slug, $name, $photo, $icon, $text])
                    <article class="gg-way">
                        <a href="{{ route('tours.show', $slug) }}" class="gg-way-img" style="background-image:url('{{ $img($photo) }}')" aria-label="{{ $name }} tours"><img src="{{ $img($icon) }}" alt="" width="120" height="120"></a>
                        <div class="gg-way-body">
                            <div class="gg-way-head">
                                <h3>{{ $name }}</h3>
                                <div class="gg-way-it"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="4.5" width="18" height="16" rx="1.5"/><path d="M3 9h18M8 2.5v4M16 2.5v4M7 13h2M11 13h2M15 13h2M7 16.5h2M11 16.5h2"/></svg>Custom Built Itinerary</div>
                                <div class="gg-way-stars"><img src="{{ $img('stars') }}" alt="5 stars" width="83" height="14" loading="lazy"><a href="{{ route('testimonials') }}">{{ ['self-drive' => 24, 'chauffeur-driven' => 28, 'coach-tours' => 25][$slug] }} reviews</a></div>
                                <hr>
                            </div>
                            <p>{{ $text }}</p>
                            <div class="gg-way-cta">
                                <button type="button" class="gg-btn" data-title="Get a quote: {{ $name }}" @click="$store.modal.show({form:'tour_card', ...$el.dataset})">Get a Quote</button>
                                <a class="more" href="{{ route('tours.show', $slug) }}">More Info</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why choose --}}
    <section class="gg-why" aria-labelledby="why-title">
        <div class="gg-why-l">
            <h2 id="why-title" style="margin:0;font:600 43px/51.6px var(--gg-serif);color:#fff;text-transform:capitalize;max-width:620px">Why Choose Go Greece Tours?</h2>
            <div class="gg-why-grid">
                @foreach($why as [$t, $d, $ic])
                    <div class="gg-why-item"><img src="{{ $img($ic) }}" alt="" width="59" height="59" loading="lazy"><div><h4>{{ $t }}</h4><p>{{ $d }}</p></div></div>
                @endforeach
            </div>
        </div>
        <div class="gg-why-r" style="background-image:url('{{ $img('why-photo') }}')" role="img" aria-label="The harbor and old town of Parga on the Ionian coast"></div>
    </section>

    {{-- Package sliders --}}
    @foreach($rows as $n => [$slug, $title, $tag, $sidePhoto, $sideIcon, $cls, $rev])
        @php $list = ($byType[$slug] ?? collect())->take(10); @endphp
        @continue($list->isEmpty())
        <section class="{{ $cls }} gg-sec" aria-labelledby="pk-{{ $slug }}">
            <div class="gg-wrap gg-pk-in">
                @if($n === 0)
                    <h2 class="gg-h2" id="pk-{{ $slug }}">Top All-Inclusive Tours You’ll Love</h2>
                    <p class="gg-lead">Our tours cover everything—accommodation, meals, transfers, and activities. These traveler favorites offer comfort, convenience, and unforgettable adventures.</p>
                @endif
                <div class="gg-pk-row {{ $rev ? 'is-rev' : '' }}">
                    <a href="{{ route('tours.show', $slug) }}" class="gg-pk-side" style="background-image:url('{{ $img($sidePhoto) }}')">
                        <img src="{{ $img($sideIcon) }}" alt="" width="69" height="66">
                        <h3 @if($n !== 0) id="pk-{{ $slug }}" @endif>{{ $title }}</h3>
                        <h5>{{ $tag }}</h5>
                    </a>
                    <div class="gg-car" data-gg-slider data-per="2" data-gap="30">
                        <div class="gg-car-vp" data-gg-vp>
                            <div class="gg-car-track" data-gg-track>
                                @foreach($list as $package)<div class="gg-car-slide">@include('partials.gg.package-card', ['package' => $package])</div>@endforeach
                            </div>
                        </div>
                        <button type="button" class="gg-car-btn prev" data-gg-prev aria-label="Previous"><svg viewBox="0 0 24 40" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 2L4 20l16 18"/></svg></button>
                        <button type="button" class="gg-car-btn next" data-gg-next aria-label="Next"><svg viewBox="0 0 24 40" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 2l16 18L4 38"/></svg></button>
                        <div class="gg-car-dots" data-gg-dots></div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    {{-- Stats band --}}
    <section class="gg-stats" style="background-image:url('{{ $img('stats-bg') }}')" aria-labelledby="stats-title">
        <div class="gg-wrap gg-stats-in">
            <img src="{{ $img('stats-icon') }}" alt="" width="114" height="142" loading="lazy">
            <h2 id="stats-title" style="margin:20px 0;font:600 40px/48px var(--gg-serif);color:#fff;width:677px;max-width:100%">Embark on Your Next Adventure<br>Book Your Dream Tour Today!</h2>
            <div class="gg-stats-grid">
                @foreach([['214', 'Greece<br>Locations'], ['149', 'Private<br>Tours'], ['12', 'Personal Advisors'], ['7', 'Days<br>Support']] as [$num, $label])
                    <div class="gg-stats-box"><h3 style="margin:0;font:700 49px/58.8px var(--gg-sans);color:#fff" data-count-to="{{ $num }}">{{ $num }}</h3><h6 @if($num === '7') style="text-transform:none" @endif>{!! $label !!}</h6></div>
                @endforeach
            </div>
            <button type="button" class="gg-btn gg-btn-275" @click="$store.modal.show()">Get Quote Now!</button>
        </div>
    </section>

    {{-- Reviews --}}
    <section class="gg-rev gg-sec" aria-labelledby="rev-title">
        <div class="gg-wrap">
            <div class="gg-rev-head">
                <div>
                    <h2 id="rev-title" style="margin:0 0 20px;font:600 48px/52.8px var(--gg-serif);color:#003049">What Our Explorers Say</h2>
                    <p>Discover the unforgettable experiences of our satisfied travellers who have explored the very best of Greece with our expertly crafted itineraries.</p>
                </div>
                @php $gr = (float) ($site['google_rating'] ?? 0); $gurl = trim($site['google_reviews_url'] ?? ''); $gtag = $gurl ? 'a' : 'div'; @endphp
                @if(($site['google_rating_enabled'] ?? '0') === '1' && $gr >= 1 && $gr <= 5)
                    <{{ $gtag }} @if($gurl) href="{{ $gurl }}" target="_blank" rel="noopener" @endif class="gg-rev-badge"><b>{{ rtrim(rtrim(number_format($gr, 1), '0'), '.') }}</b><span><span class="st">★★★★★</span><span class="t">Excellent Rated</span><span class="s">{{ rtrim($site["google_reviews_count"] ?? "207", "+") }}+ verified reviews<span class="sr-only"> Excellent reviews on Google</span></span></span></{{ $gtag }}>
                @endif
            </div>
            <div class="gg-rev-row" data-gg-slider data-per="3" data-gap="25" style="display:block;padding:10px">
                <div data-gg-vp style="overflow:hidden"><div class="gg-car-track" data-gg-track style="gap:0">
                    @foreach($testimonials->take(9) as $t)
                        <div class="gg-car-slide" style="margin-right:25px"><div class="gg-rev-card" style="height:100%"><div>
                            <div class="gg-rev-top"><h3>{{ $t->name }}</h3><span class="stars" aria-label="5 out of 5">★★★★★</span></div>
                            <p>{{ $t->quote }}</p>
                        </div></div></div>
                    @endforeach
                </div></div>
            </div>
        </div>
    </section>

    {{-- Stress-free payments --}}
    <section class="gg-pay gg-sec" aria-labelledby="pay-title">
        <div class="gg-wrap gg-pay-in">
            <div class="gg-pay-l">
                <h2 id="pay-title" style="margin:0;font:600 40px/44px var(--gg-serif);color:var(--gg-navy);max-width:455px">Stress-Free Payments with Our Simple Online Booking System</h2>
                <p>Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments from your group, making booking smooth and simple.</p>
                <button type="button" class="gg-btn gg-btn-275" @click="$store.modal.show()">Get Quote Now!</button>
            </div>
            <div class="gg-pay-r">
                @foreach($pay as $k => [$t, $d, $ic])
                    <div class="gg-pay-card {{ $k === 0 ? 'is-blue' : '' }}"><img src="{{ $img($ic) }}" alt="" width="56" height="56" loading="lazy"><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Gallery --}}
    <section class="gg-gal" aria-labelledby="gal-title">
        <div class="gg-gal-head">
            <h2 id="gal-title" style="margin:0;font:600 40px/44px var(--gg-serif);color:var(--gg-navy)">Gallery</h2>
            <p>Step into the beauty of Greece through our gallery. Each photo tells a story of breathtaking landscapes, vibrant culture, and unforgettable adventures</p>
        </div>
        <div class="gg-gal-vp" data-gg-slider data-slide-w="360" data-gap="0">
            <div data-gg-vp style="overflow:hidden"><div class="gg-gal-track" data-gg-track>
                @foreach([['gallery-1', 'Admire the Acropolis of Athens'], ['gallery-2', 'Behold the monasteries of Meteora'], ['gallery-3', 'Drink Greece’s iconic spirit'], ['gallery-4', 'Hike the Samaria Gorge'], ['gallery-5', 'Share a toast in Mykonos'], ['gallery-6', 'Wander Elafonisi pink beach']] as [$g, $alt])
                    <img src="{{ $img($g) }}" alt="{{ $alt }}" width="360" height="360" loading="lazy">
                @endforeach
            </div></div>
            <button type="button" class="gg-gal-btn prev" data-gg-prev aria-label="Previous"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M15 4L7 12l8 8"/></svg></button>
            <button type="button" class="gg-gal-btn next" data-gg-next aria-label="Next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M9 4l8 8-8 8"/></svg></button>
        </div>
    </section>

    {{-- Partners --}}
    <section class="gg-partners" aria-labelledby="partners-title">
        <img src="{{ $img('partners-icon') }}" alt="" width="67" height="76" loading="lazy" style="margin-top:0">
        <h2 id="partners-title" style="margin:0;font:600 43px/51.6px var(--gg-serif);color:#fff">Our Partners</h2>
        <div class="gg-marquee" aria-hidden="true"><div class="gg-marquee-track">@for($r = 0; $r < 2; $r++)@foreach($partners as $p)<img src="{{ $img('partner-'.$p) }}" alt="" height="77" loading="lazy">@endforeach @endfor</div></div>
    </section>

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
                            <a class="gg-art-read" href="{{ $post ? route('blog.show', $post->slug) : route('blog.index') }}"><span>Read More</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 12h17M14 6l6 6-6 6"/></svg></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
