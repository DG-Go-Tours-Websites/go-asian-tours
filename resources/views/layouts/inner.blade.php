@extends('layouts.app')

{{-- Inner page layout in the goasiantours.com style (About, Why Us, Contact, FAQs, Team, Testimonials, Terms, content pages):
     photo banner with the page h1, the page content, optional extra sections, then testimonials (only when switched on)
     and "Request a quote".
     Data (pass with @extends): heroImage (media path), heroTitle (the h1, default the page title), heroText (plain text),
     wide (bool: no narrow text column), testimonialsOn (bool), contactToday (bool). Sections: main, after. --}}
@php
    $banner = \App\Models\Media::forPath($heroImage ?? null) ?? \App\Models\Media::byStem('gat-hero-2') ?? \App\Models\Media::byStem('gat-hero-1');
@endphp
@if($banner)
    @push('head')
        <link rel="preload" as="image" href="{{ $banner->url(1280) }}" imagesrcset="{{ $banner->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
@section('content')
    <section class="relative isolate overflow-hidden pb-16 pt-32 text-center text-white sm:pb-20 sm:pt-44" aria-labelledby="page-title">
        @if($banner)<x-picture :path="$banner->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
        <div class="absolute inset-0 -z-10 bg-brand-pine-dark/60" aria-hidden="true"></div>
        <div class="container-x max-w-3xl">
            <h1 id="page-title" class="uppercase text-white text-[2rem] leading-tight sm:text-5xl">{{ $heroTitle ?? $page->title ?? '' }}</h1>
            @if(! empty($heroText))<p class="mx-auto mt-5 max-w-2xl text-white/90 sm:text-lg">{{ $heroText }}</p>@endif
        </div>
    </section>
    @if(View::hasSection('main'))
        <div class="bg-white py-14 lg:py-20">
            <div class="container-x {{ ($wide ?? false) ? '' : 'max-w-3xl' }}">@yield('main')</div>
        </div>
    @endif
    @yield('after')
    @if($testimonialsOn ?? true)
        @include('partials.gat.testimonials', ['testimonials' => $testimonials ?? \App\Models\Testimonial::active()->get()])
    @endif
    @if($contactToday ?? true)@include('partials.gat.request-quote')@endif
@endsection
@section('flush_footer', '1')
