@php
    // Header copied from gogreecetours.com (2026-11-30): transparent top bar (email, phone, "Get $1,000 off", Start Your Adventure)
    // + logo and menu (Home, Self Drive, Chauffeur Driven, Coach Tours, FAQS, About Us, Contact Us) with pale-blue mega menus of photo cards.
    $m = fn (string $stem) => asset("images/home/mega-".str_replace(["ggt-mega-", "self-drive"], ["", "self"], $stem).".webp");
    $menus = [
        'self' => ['Self Drive', route('tours.show', 'self-drive'), [
            ['DRIVE YOUR GREEK ADVENTURE', route('tours.show', 'self-drive'), 'ggt-mega-self-drive', 'Experience Greece’s stunning landscapes and ancient culture at your own pace with our expertly crafted self-drive itineraries.'],
        ]],
        'chauffeur' => ['Chauffeur Driven', route('tours.show', 'chauffeur-driven'), [
            ['SIT BACK & SAVOR GREECE', route('tours.show', 'chauffeur-driven'), 'ggt-mega-chauffeur', 'Experience Greece’s stunning landscapes and ancient culture in ultimate comfort. Sit back, relax, and let our professional drivers guide you through expertly crafted itineraries.'],
        ]],
        'coach' => ['Coach Tours', route('tours.show', 'coach-tours'), [
            ['YOUR GUIDED GREEK JOURNEY', route('tours.show', 'coach-tours'), 'ggt-mega-coach', 'Experience Greece’s stunning landscapes and ancient culture in total comfort. Let us handle the driving while you relax, socialize, and take in the sights on our expertly crafted guided coach tours.'],
        ]],
        'about' => ['About Us', route('about'), [
            ['Why Us', url('/why-us'), 'ggt-mega-why-us', 'Choosing the right local experts makes all the difference. Discover why our deep knowledge of Greece transforms an ordinary vacation into a legendary journey.'],
            ['Meet Our Team', route('team'), 'ggt-mega-team', 'Behind every unforgettable Greek adventure is a passionate team. Get to know the travel experts and local specialists who are dedicated to crafting your perfect itinerary.'],
            ['Testimonials', route('testimonials'), 'ggt-mega-testimonial', 'Hear from travelers whose Greek holidays became extraordinary experiences. Read firsthand accounts of the lifelong memories made on our expertly planned tours.'],
            ['Blogs', route('blog.index'), 'ggt-mega-blog', 'From hidden tavernas to spectacular ancient ruins, our blog is your gateway to Greece. Discover insider tips and inspiring travel stories to help plan your perfect getaway.'],
        ]],
    ];
    // Tour type menus: a heading + the featured trips (lists kept in App\Support\CoachTrips), as in the source menu.
    $boxes = [
        'self' => ['Discover even more of Greece on our Exclusive Self-Drive Tours!', \App\Support\CoachTrips::all('self-drive')],
        'chauffeur' => ['Discover even more of Greece on our Exclusive Chauffeur-Driven Tours!', \App\Support\CoachTrips::all('chauffeur-driven')],
        'coach' => ['Discover even more of Greece on our Exclusive Coach Tours!', \App\Support\CoachTrips::all('coach-tours')],
    ];
    $logo = \App\Models\Media::forPath($site['logo'] ?? null);
    // Phones/tablets: the header is always dark (see-through over a dark hero, navy after scrolling or on light pages), so the white logo
    // (round badge logo). An uploaded logo (Site settings) is shown as uploaded.
    $logoSrc = $logo ? $logo->url(min(480, max($logo->widths))) : asset('images/home/logo-white.webp');
    $logoDesktop = $logo ? null : asset('images/site/logo.png').'?v='.@filemtime(public_path('images/site/logo.png')); // desktop keeps the original colours
    $solid = \Illuminate\Support\Facades\View::hasSection('solid_header');
    $email = $site['email'] ?? '';
    $phone = $site['phone'] ?? '';
    $phoneDisplay = $site['phone_display'] ?: $phone;
@endphp
<header class="gg-header {{ $solid ? 'is-solid-page' : '' }}"
        x-data="{ mobile: false, menu: null, scrolled: false, t: null,
                  open(n) { clearTimeout(this.t); this.menu = n },
                  shut(n) { this.t = setTimeout(() => { if (this.menu === n) this.menu = null }, 120) } }"
        @keydown.escape="mobile = false; menu = null" @click.outside="menu = null"
        x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24"
        :class="{ 'is-scrolled': scrolled || mobile, 'is-open': menu }">
    <div class="gg-header-in">
        <a href="{{ route('home') }}" class="gg-logo" aria-label="{{ $site['brand_name'] }}">
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="80" height="79"@if(! $logo) class="gg-logo-w"@endif>
            @if(! $logo)<img src="{{ asset('images/home/logo.webp') }}" alt="" width="56" height="55" class="gg-logo-col" aria-hidden="true">@endif
        </a>

        <nav class="gg-nav" aria-label="Main">
            <div class="gg-nav-item"><a href="{{ route('home') }}" class="gg-nav-link" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a></div>
            @foreach($menus as $key => [$label, $href, $cards])
                @if($key === 'about')<div class="gg-nav-item"><a href="{{ route('faqs') }}" class="gg-nav-link" @if(request()->routeIs('faqs')) aria-current="page" @endif>FAQS</a></div>@endif
                <div class="gg-nav-item" @mouseenter="open('{{ $key }}')" @mouseleave="shut('{{ $key }}')">
                    <a href="{{ $href }}" class="gg-nav-link" @focus="open('{{ $key }}')" @if(request()->is('tours/'.(['self' => 'self-drive', 'chauffeur' => 'chauffeur-driven', 'coach' => 'coach-tours'][$key] ?? '-').'*')) aria-current="page" @endif>{{ $label }}<span class="gg-caret" aria-hidden="true"></span></a>
                    <div id="mega-{{ $key }}" x-show="menu === '{{ $key }}'" x-cloak class="gg-mega" @mouseenter="open('{{ $key }}')" @mouseleave="shut('{{ $key }}')">
                        @if(isset($boxes[$key]))
                            @php [$card] = $cards; $trips = $boxes[$key][1]; @endphp
                            <div class="gg-mega-in gg-mega-trip">
                                <a href="{{ $card[1] }}" class="gg-mega-card" @click="menu = null">
                                    @if($p = $m($card[2]))<img src="{{ $p }}" alt="" width="341" height="200" loading="lazy" decoding="async">@endif
                                    <h3>{{ $card[0] }}</h3><p>{{ $card[3] }}</p>
                                </a>
                                <div class="gg-mega-list">
                                    <h3>{{ $boxes[$key][0] }}</h3>
                                    <ul>@foreach($trips as $trip)<li><a href="{{ $trip->url }}" @click="menu = null">@if($trip->photo)<x-picture :path="$trip->photo" alt="" sizes="100px"/>@endif<span>{{ $trip->title }}</span></a></li>@endforeach</ul>
                                    <div class="gg-mega-more"><a href="{{ $href }}" @click="menu = null">View More Packages</a></div>
                                </div>
                            </div>
                        @else
                            <div class="gg-mega-in gg-mega-about">
                                @foreach($cards as [$title, $url, $stem, $text])
                                    <a href="{{ $url }}" @click="menu = null">
                                        @if($p = $m($stem))<img src="{{ $p }}" alt="" width="268" height="150" loading="lazy" decoding="async">@endif
                                        <h3>{{ $title }}</h3><p>{{ $text }}</p>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
            <div class="gg-nav-item"><a href="{{ route('contact') }}" class="gg-nav-link" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact Us</a></div>
        </nav>

        <button type="button" class="gg-mobile-btn" aria-label="Menu" :aria-label="mobile ? 'Close menu' : 'Open menu'" :aria-expanded="mobile" aria-controls="mobile-menu" @click="mobile = !mobile">
            <span x-text="mobile ? 'Close' : 'Menu'">Menu</span>
            <x-icon name="menu" class="size-6" x-show="!mobile"/>
            <x-icon name="x" class="size-6" x-show="mobile" x-cloak/>
        </button>
    </div>

    {{-- Mobile mega menu (below lg): fills the screen under the bar and locks the page scroll. Quick actions on top,
         then one accordion per menu with "View all" + a grid of photo tiles (the same $menus cards as desktop),
         simple links, and contact details at the bottom. --}}
    <nav id="mobile-menu" class="lg:hidden bg-white text-brand-navy" x-show="mobile" x-cloak aria-label="Mobile"
         x-data="{ sec: 'self' }" x-effect="document.documentElement.classList.toggle('overflow-hidden', mobile)"
         x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="flex h-[calc(100svh-4rem)] flex-col overflow-y-auto overscroll-contain">
            <div class="container-x grid grid-cols-2 gap-2 border-b border-brand-sky py-3">
                <button type="button" class="btn btn-primary btn-sm" @click="mobile = false; $store.modal.show()">Free Quote</button>
                @if($phone)
                    <a class="btn btn-outline-blue btn-sm" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" class="size-3.5"/> Call Us</a>
                @else
                    <a class="btn btn-outline-blue btn-sm" href="{{ route('contact') }}">Contact Us</a>
                @endif
            </div>

            <div class="container-x py-1">
                <a class="flex items-center justify-between border-b border-brand-sky py-3.5 text-[0.95rem] font-bold" href="{{ route('home') }}">Home</a>
                @foreach($menus as $key => [$label, $href, $cards])
                    @if($key === 'about')<a class="flex items-center justify-between border-b border-brand-sky py-3.5 text-[0.95rem] font-bold" href="{{ route('faqs') }}" @click="mobile = false">FAQS</a>@endif
                    <div class="border-b border-brand-sky">
                        <button type="button" class="flex w-full items-center justify-between py-3.5 text-[0.95rem] font-bold" :class="sec === '{{ $key }}' && 'text-brand-blue'"
                                :aria-expanded="sec === '{{ $key }}'" aria-controls="m-{{ $key }}" @click="sec = sec === '{{ $key }}' ? null : '{{ $key }}'">
                            {{ $label }}
                            <span class="grid size-7 place-items-center rounded-full bg-brand-sky-light transition" :class="sec === '{{ $key }}' && 'rotate-180 bg-brand-sky'"><x-icon name="chevron-down" class="size-4"/></span>
                        </button>
                        <div id="m-{{ $key }}" x-show="sec === '{{ $key }}'" x-cloak class="pb-4">
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($cards as [$title, $url, $stem, $text])
                                    <a href="{{ $url }}" class="group relative block h-28 overflow-hidden rounded-lg bg-brand-sky {{ $loop->last && $loop->count % 2 ? 'col-span-2' : '' }}" @click="mobile = false">
                                        @if($p = $m($stem))<img src="{{ $p }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105">@endif
                                        <span class="absolute inset-0 bg-gradient-to-t from-[#02213d]/85 via-[#02213d]/25 to-transparent"></span>
                                        <span class="absolute inset-x-3 bottom-2.5 text-[0.85rem] font-bold leading-tight text-white">{{ $title }}</span>
                                    </a>
                                @endforeach
                            </div>
                            @if(isset($boxes[$key]))
                                <div class="mt-3 rounded-lg bg-brand-sky-light p-4">
                                    <p class="text-[0.95rem] font-bold leading-snug text-brand-blue">{{ $boxes[$key][0] }}</p>
                                    <ul class="mt-2 text-[0.9rem]">
                                        @foreach($boxes[$key][1] as $trip)
                                            <li><a href="{{ $trip->url }}" class="flex items-start gap-2.5 py-1.5" @click="mobile = false"><x-icon name="castle" class="mt-0.5 size-4 shrink-0 text-brand-red"/>{{ $trip->title }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <a href="{{ $href }}" class="mt-3 inline-flex items-center gap-1.5 text-[0.8rem] font-bold uppercase tracking-wider text-brand-blue" @click="mobile = false">View all {{ $label }} <x-icon name="arrow-right" class="size-3.5"/></a>
                        </div>
                    </div>
                @endforeach
                <a class="flex items-center justify-between border-b border-brand-sky py-3.5 text-[0.95rem] font-bold" href="{{ route('contact') }}" @click="mobile = false">Contact Us</a>
                <div class="grid grid-cols-2 gap-x-4 py-2 text-[0.9rem] font-semibold">
                    @foreach([['Destinations', route('destinations.index')], ['All Packages', route('packages.index')], ['Travel Blog', route('blog.index')], ['FAQs', route('faqs')], ['Testimonials', route('testimonials')]] as [$t, $u])
                        <a class="flex items-center justify-between border-b border-brand-sky py-3" href="{{ $u }}" @click="mobile = false">{{ $t }} <x-icon name="arrow-right" class="size-3.5 text-brand-blue"/></a>
                    @endforeach
                </div>
            </div>

            <div class="mt-auto bg-brand-sky-light">
                <div class="container-x space-y-2 py-4 text-sm">
                    <button type="button" class="flex w-full items-center gap-3 rounded-lg bg-brand-navy px-4 py-3 text-left text-white"
                            data-title="Get $1,000 off your Greece trip" @click="mobile = false; $store.modal.show({form:'header_modal', ...$el.dataset})">
                        <x-icon name="sparkle" class="size-5 shrink-0 text-brand-gold"/>
                        <span><span class="block font-bold">Get $1,000 Off</span><span class="block text-[0.75rem] text-white/75">Ask us how to save on your Greece trip</span></span>
                    </button>
                    @if($phone)<a class="flex items-center gap-3 py-1 font-semibold" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" class="size-4 text-brand-blue"/>{{ $phoneDisplay }} <span class="text-ink-soft font-normal">USA/Canada</span></a>@endif
                    @if($email)<a class="flex items-center gap-3 py-1 font-semibold" href="mailto:{{ $email }}"><x-icon name="mail" class="size-4 text-brand-blue"/>{{ $email }}</a>@endif
                </div>
            </div>
        </div>
    </nav>
</header>
