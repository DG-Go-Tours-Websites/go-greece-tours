@extends('layouts.inner', ['testimonialsOn' => false, 'contactToday' => false])

@section('main')
    <h1 class="text-3xl font-extrabold leading-tight text-brand-blue sm:text-4xl">{{ $page->title }}</h1>
    <div class="ggt-prose mt-6">{!! $content !!}</div>
    <p class="mt-8 text-sm text-ink-soft">Version {{ \App\Models\Setting::get('terms_version', config('gogreece.terms_version')) }}</p>
@endsection
