@php $img = fn (string $n) => asset('images/home/'.$n.'.webp'); @endphp
@php
$pay = [
    ['No More Payment Hassles', 'Each traveler pays individually online, so managing payments is easy and hassle-free.', 'pay-1'],
    ['Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere with ease and confidence.', 'pay-2'],
    ['Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly for your convenience.', 'pay-3'],
    ['Flexible Payment Options', 'Choose the best payment option for everyone, ensuring a smooth, flexible process.', 'pay-4'],
];
@endphp
{{-- Stress-free payments --}}
<section class="gg-pay gg-sec" aria-labelledby="pay-title">
    <div class="gg-wrap gg-pay-in">
        <div class="gg-pay-l">
            <h2 id="pay-title" style="margin:0;font:600 40px/44px var(--gg-serif);color:var(--gg-navy);max-width:455px">Stress-Free Payments with Our Simple Online Booking System</h2>
            <p>Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments from your group, making booking smooth and simple.</p>
            <button type="button" class="gg-btn gg-btn-275" @click="$store.modal.show()">Get Quote Now!</button>
        </div>
        <div class="gg-pay-r" data-gg-snap>
            @foreach($pay as $k => [$t, $d, $ic])
                <div class="gg-pay-card {{ $k === 0 ? 'is-blue' : '' }}"><img src="{{ $img($ic) }}" alt="" width="56" height="56" loading="lazy"><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>
