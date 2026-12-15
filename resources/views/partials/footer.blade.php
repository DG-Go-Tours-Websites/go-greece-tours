{{-- Footer of gogreecetours.com (measured 2026-12-15): pale-blue quote band, white four-column block (Call Now / Email / Address, Quick Links, Pages, logo + blurb),
     blue copyright bar. Plus the desktop sticky quote bar that slides up after scrolling. Styles: resources/css/greece-home.css (.gg-foot-*). --}}
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $phoneText = $site['phone_display'] ?: ($site['phone'] ?? '');
@endphp
<footer>
    <div class="gg-page gg-foot-quote">
        <div class="gg-wrap">
            <h3>Request your custom quote today and start planning your dream trip!</h3>
            <button type="button" class="gg-btn gg-btn-275" @click="$store.modal.show()">Get Quote Now!</button>
            <h4>Consult with our Travel Specialists at</h4>
            @if($tel)<a class="ph" href="tel:{{ $tel }}">{{ $phoneText }}</a>@endif
        </div>
    </div>
    <div class="gg-page gg-foot-main">
        <div class="gg-wrap">
            <div class="gg-foot-grid">
                <div class="c1">
                    @if($tel)
                        <div class="gg-foot-ct"><h5><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>Call Now</h5><a href="tel:{{ $tel }}">{{ $phoneText }}</a></div>
                    @endif
                    @if(!empty($site['email']))
                        <div class="gg-foot-ct"><h5><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3 7l9 6 9-6"/></svg>Email</h5><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></div>
                    @endif
                    @if(!empty($site['address']))
                        <div class="gg-foot-ct"><h5><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 21s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>Address</h5><p>{!! preg_replace('/,\s/', ',<br>', e($site['address']), 1) !!}</p></div>
                    @endif
                </div>
                <nav class="c2" aria-label="Quick links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('tours.show', 'self-drive') }}">Self Drive</a></li>
                        <li><a href="{{ route('tours.show', 'coach-tours') }}">Coach Tours</a></li>
                        <li><a href="{{ route('tours.show', 'chauffeur-driven') }}">Chauffeur Driven</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    </ul>
                </nav>
                <nav class="c3" aria-label="Pages">
                    <h4>Pages</h4>
                    <ul>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('terms') }}">Terms and Conditions</a></li>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('faqs') }}">FAQS</a></li>
                    </ul>
                </nav>
                <div class="c4">
                    <img src="{{ asset('images/home/logo.webp') }}" alt="{{ $site['brand_name'] }}" width="80" height="79" loading="lazy">
                    <p>Our insider knowledge of Greece ensures you get the best and most authentic experience possible.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="gg-page gg-foot-bar">
        <div>
            <p>&copy; {{ date('Y') }} GoGreeceTours. All rights reserved</p>
            @if(!empty($site['facebook_url']))
                <a href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-1.6 19.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.3v7A10 10 0 0 0 12 2z"/></svg></a>
            @endif
        </div>
    </div>
</footer>

<div class="gg-page gg-sticky" data-gg-sticky>
    <span>Consult with our Travel Specialists at</span>
    @if($tel)<a class="ph" href="tel:{{ $tel }}">{{ $phoneText }}</a>@endif
    <button type="button" class="gg-btn" @click="$store.modal.show()">Request A Quote <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 12h17M14 6l6 6-6 6"/></svg></button>
</div>
