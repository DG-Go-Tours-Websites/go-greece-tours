@extends('layouts.app')

{{-- Contact Us, laid out from the owner's reference screenshot: photo hero, details on the left (head office, support email, phone,
     operating hours, social), the enquiry form in a navy card on the right, then the shared stats band, reviews, payments, partners
     and articles. The one enquiry form is <x-enquiry-form> (never a second submission path). Details: Admin > Site settings.
     Styles: .gg-ct* in resources/css/greece-home.css. --}}
@php
    $hero = \App\Models\Media::where('original_name', 'owner:contact-hero.png')->first();
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $phoneShown = ($site['phone_display'] ?? '') ?: ($site['phone'] ?? '');
@endphp
@section('solid_header', '1')
@section('content')
<div class="gg-page">
    <section class="gg-ct-hero" aria-labelledby="ct-title">
        @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" alt=""/>@endif
        <div class="gg-ct-hero-in">
            <h1 id="ct-title">Contact Us</h1>
            <p>Have questions or need help planning your trip? Our team is here to assist you every step of the way.</p>
        </div>
    </section>

    <section class="gg-ct" aria-label="Contact details and enquiry form">
        <div class="gg-ct-in">
            <div class="gg-ct-info">
                <h2 class="gg-ct-h">We’re Here to Help You Explore Greece</h2>
                <p>Have questions about one of our packages or need assistance with your booking? Our dedicated team of Mediterranean travel experts is here to help you every step of the way.</p>
                <h3>Get in Touch with Us</h3>
                @if(! empty($site['address']))<h4>Head Office</h4><p>{{ $site['address'] }}</p>@endif
                @if(! empty($site['email']))<h4>Customer Support Email:</h4><p><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></p>@endif
                @if($tel)<h4>Phone:</h4><p><a href="tel:{{ $tel }}">{{ $phoneShown }}</a></p>@endif
                <h3>Operating Hours:</h3>
                <h4>Monday – Friday:</h4><p>9:00 AM – 7:00 PM (EST)</p>
                <h4>Saturday:</h4><p>10:00 AM – 4:00 PM (EST)</p>
                <h4>Sunday:</h4><p>Closed (Available via email)</p>
                <h3>Connect with Us</h3>
                <p class="gg-ct-social">
                    @if(! empty($site['facebook_url']))<a href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-1.6 19.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.3v7A10 10 0 0 0 12 2z"/></svg></a>@endif
                    @if(! empty($site['instagram_url']))<a href="{{ $site['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>@endif
                </p>
            </div>
            <div class="gg-ct-form">
                <h2>Send Us a Message</h2>
                <p class="gg-ct-form-sub">Fill out the quick form below and one of our Travel Experts will respond within 24 hours.</p>
                <x-enquiry-form form-id="contact" form-name="contact" :extras="true" submit-label="Submit Enquiry"/>
            </div>
        </div>
    </section>

    @include('partials.gg.stats')
    @include('partials.gg.reviews')
    @include('partials.gg.payments')
    @include('partials.gg.partners')
    @include('partials.gg.articles')
</div>
@endsection
