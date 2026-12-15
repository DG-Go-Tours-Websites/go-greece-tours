{{-- About Us, laid out like gogreecetours.com/about-us: survey hero, text + sidebar, testimonials, Contact Us Today.
     Text: Admin > Pages > About (copied from the source by `php artisan source:import`). --}}
@extends('layouts.inner')

@section('main')
    <h1 class="text-center text-3xl font-extrabold uppercase sm:text-4xl">About <span class="text-brand-red">Us</span></h1>
    {{-- as on the source, "Greece's premier" is red; $content is already sanitised --}}
    <div class="ggt-prose ggt-about mt-6">{!! preg_replace("/GREECE(?:'|’|&#0?39;|&apos;)S PREMIER/u", '<span class="text-brand-red">$0</span>', $content) !!}</div>
@endsection
