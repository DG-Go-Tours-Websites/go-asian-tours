{{-- Contact Us, laid out as goasiantours.com/contact-us/ (2026-12-07): rice-field photo hero; grey band with a photo and "Get in
     Touch with Us" (head office, support email, phone, operating hours); "Send Us a Message" with the enquiry form; reviews,
     "Our Articles" and "Request a quote". Contact details and hours: Admin > Site settings; the text under "Send Us a Message":
     Admin > Pages > Contact (falls back to the source's line). --}}
@extends('layouts.app')

@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $phoneShown = $site['phone_display'] ?: ($site['phone'] ?? '');
    $address = $site['address'] ?? '';
    $hours = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($site['opening_hours'] ?? '')))));
    $side = \App\Models\Media::byStem('gat-contact-side');
    $contactIntro = trim(strip_tags($content)) !== '' ? $content : '<p>Fill out the quick form below and one of our Travel Designers will respond within 24 hours.</p>';
@endphp

@section('content')
    @include('partials.gat.page-hero', ['image' => \App\Models\Media::byStem('gat-contact-hero') ?? \App\Models\Media::byStem('gat-hero-1'), 'title' => $page->title, 'size' => 100, 'short' => true])

    <section class="gat-section-grey py-14 lg:py-[5.6rem]" aria-labelledby="touch-title">
        <div class="container-x grid items-center gap-12 lg:grid-cols-[38.125rem_1fr] lg:gap-[6.25rem]">
            @if($side)<x-picture :path="$side->path" :alt="$side->alt ?? ''" sizes="(min-width: 1024px) 38rem, 100vw" class="h-[26rem] w-full object-cover sm:h-[34rem] lg:h-[43.75rem]"/>@endif
            <div class="mobile-center">
                <img src="{{ asset('images/site/ornament-phone.svg') }}" alt="" width="119" height="84" class="h-auto w-[6.375rem] max-lg:mx-auto" loading="lazy">
                <h2 id="touch-title" class="mt-5 font-display text-2xl font-normal uppercase leading-tight text-ink lg:text-[1.75rem]">Get in Touch with Us</h2>
                @if($address)
                    <p class="mt-6 text-xl font-medium leading-tight">Head Office</p>
                    <p class="mt-1.5 max-w-[35rem] text-lg leading-[1.2] max-lg:mx-auto">{{ $address }}</p>
                @endif
                @if(! empty($site['email']))
                    <p class="mt-6 text-xl font-medium leading-tight">Customer Support Email:</p>
                    <a href="mailto:{{ $site['email'] }}" class="mt-1 inline-block text-lg hover:text-brand-copper-dark">{{ $site['email'] }}</a>
                @endif
                @if($tel)
                    <p class="mt-3 text-xl font-medium leading-tight">Phone (Available):</p>
                    <a href="tel:{{ $tel }}" class="mt-1.5 inline-block text-[1.75rem] font-light leading-none text-brand-copper-dark hover:text-brand-copper sm:text-[2.1875rem]">{{ $phoneShown }}</a>
                @endif
                @if($hours)
                    <h3 class="mt-9 font-display text-2xl font-medium uppercase leading-tight text-ink lg:text-[1.75rem]">Operating Hours</h3>
                    <ul class="mt-6 space-y-3 text-lg font-medium leading-tight lg:text-xl">
                        @foreach($hours as $line)<li>{{ $line }}</li>@endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>

    <section class="bg-white py-14 lg:pb-[5.6rem] lg:pt-[5.6rem]" aria-labelledby="message-title">
        <div class="container-x max-w-[42.5rem]">
            <h2 id="message-title" class="text-center font-display text-[2rem] font-normal uppercase leading-none text-brand-pine-dark sm:text-[2.75rem]">Send Us a Message</h2>
            <div class="mx-auto mt-5 max-w-[30rem] text-center text-lg leading-[1.25] lg:text-[1.375rem]">{!! $contactIntro !!}</div>
            <div class="mt-10">
                <x-enquiry-form form-id="contact" form-name="contact" submit-label="Send Message"/>
            </div>
        </div>
    </section>

    @include('partials.gat.testimonials', ['testimonials' => $testimonials])
    @include('partials.gat.articles', ['posts' => $posts])
    @include('partials.gat.request-quote')
@endsection
@section('flush_footer', '1')
@section('dark_header', '1')
