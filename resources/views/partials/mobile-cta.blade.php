{{-- Phones only: one "Request A Quote" bar (and a round call button) pinned to the bottom of every public page, like
     gogreecetours.com. The spacer keeps the footer's last row visible above the bar. Sits under the header/mobile
     menu and the popup form. --}}
@php $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? ''); @endphp
<div class="h-[calc(5rem+env(safe-area-inset-bottom))] bg-[#1e2231] md:hidden" aria-hidden="true"></div>
<nav aria-label="Quick contact" class="gg-mcta fixed inset-x-0 bottom-0 z-30 flex items-center justify-center gap-3 bg-white px-3 pb-[env(safe-area-inset-bottom)] shadow-[0_-6px_18px_rgb(0_0_0/0.15)] md:hidden">
    <button type="button" class="gg-btn gg-mcta-btn" @click="$store.modal.show()">Request A Quote <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 12h17M14 6l6 6-6 6"/></svg></button>
    @if($tel)
        <a href="tel:{{ $tel }}" class="gg-mcta-call" aria-label="Call {{ $site['phone_display'] ?: $site['phone'] }}"><x-icon name="phone" class="size-6"/></a>
    @endif
</nav>
