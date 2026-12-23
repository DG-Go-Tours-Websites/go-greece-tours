@php $img = fn (string $n) => asset('images/home/'.$n.'.webp'); @endphp
{{-- Special offers --}}
<section class="gg-sec gg-offer" aria-labelledby="offer-title">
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
