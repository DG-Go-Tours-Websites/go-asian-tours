{{-- Why Us, laid out as goasiantours.com/why-us/ (2026-12-07): 600px photo hero with the h1 on the left and the page text
     (Admin > Pages > Why Us); "How it works / A seamless 5-step process" with the five copper numbers; the "Luxury redefined.
     Asia rediscovered." photo band; "Why travelers like / Our seamless process"; five alternating rows (pale number, drawn icon,
     two-line title, text, Request a quote, photo); then partners, reviews, the newsletter band and "Request a quote".
     Step, band and row copy is as written on the source; numbers and icons are the source's own SVGs (public/images/site/why-*). --}}
@extends('layouts.app')

@php
    $photo = fn ($stem) => \App\Models\Media::byStem($stem);
    $whySteps = ['Explore & Get Inspired', 'Customize Your Dream Trip', 'Confirm & Secure Your Booking', 'Receive Your Luxury Travel Pack', 'Travel in Style & Comfort'];
    $whyRows = [
        ['Explore and', 'Get Inspired', 'Browse our curated collection of luxury tour packages across Asia—from serene island escapes to vibrant cultural expeditions. Each tour page is filled with detailed itineraries, highlights, and inclusions to spark your wanderlust.'],
        ['Customize', 'Your Trip', 'Found a tour you love? Let’s make it yours. Submit a Customize Quote Request directly from the package page or contact our travel experts to personalize your itinerary, upgrade accommodations, adjust travel dates, or add exclusive experiences.'],
        ['Expert', 'Local Guides', 'Our certified, multilingual guides are more than just tour leaders—they’re passionate storytellers and cultural ambassadors who bring each destination to life. You’ll get the kind of insight and access only a true local can offer, delivered with warmth, professionalism, and discretion.'],
        ['Seamless', 'Journey', 'From airport pick-up to check-out, we take care of everything. Private transfers, priority check-ins, restaurant reservations, activity scheduling—it’s all handled. And if anything changes during your journey, our 24/7 concierge team is just a call or message away.'],
        ['Exclusive Experiences', 'VIP Access', 'Enjoy behind-the-scenes access to temples, palaces, private villas, and world-class events. Dine with master chefs, meditate with monks, or cruise untouched lagoons—our curated experiences offer rare opportunities that go far beyond ordinary tourism.'],
    ];
    // natural sizes of the source's number SVGs (pale row numbers)
    $whyNum = [[65, 60], [86, 60], [86, 60], [86, 60], [70, 50]];
    $heroText = trim(html_entity_decode(strip_tags($content)));
    $band = $photo('gat-why-band');
@endphp

@section('content')
    @include('partials.gat.page-hero', ['image' => $photo('gat-why-hero') ?? $photo('gat-why-thumb'), 'title' => $page->title, 'text' => $heroText, 'align' => 'left'])

    <section class="bg-white pb-14 pt-16 lg:pb-[4.4rem] lg:pt-[5.6rem]" aria-labelledby="how-title">
        <div class="container-x">
            <h2 id="how-title" class="text-center font-display text-[1.75rem] font-medium uppercase leading-none text-ink lg:text-[2rem]">How it works</h2>
            <p class="mt-2.5 text-center text-lg uppercase leading-none lg:text-xl">A seamless 5-step process</p>
            <ol class="mt-12 grid grid-cols-2 gap-x-6 gap-y-8 sm:grid-cols-3 lg:mt-[4.4rem] lg:grid-cols-5 lg:gap-0">
                @foreach($whySteps as $s)
                    <li class="flex items-center gap-1 max-lg:justify-center {{ $loop->last ? 'max-sm:col-span-2' : '' }}">
                        <img src="{{ asset('images/site/why-step-0'.$loop->iteration.'.svg') }}" alt="" width="75" height="75" class="size-[3.875rem] shrink-0 lg:size-[4.6875rem] {{ $loop->first ? 'lg:size-[3.875rem]' : '' }}" loading="lazy">
                        <span class="sr-only">Step {{ $loop->iteration }}:</span>
                        <span class="max-w-[7.7rem] text-base leading-[1.6] text-brand-copper-dark lg:text-lg">{{ $s }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="relative isolate overflow-hidden py-16 text-white lg:h-[28.125rem] lg:py-[5.6rem]" aria-labelledby="redef-title">
        @if($band)<x-picture :path="$band->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover object-bottom"/>@endif
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-black/60 via-black/30 to-transparent" aria-hidden="true"></div>
        <div class="container-x">
            <h2 id="redef-title" class="font-display font-medium uppercase leading-none text-white max-sm:text-center">
                <span class="block text-2xl sm:text-[2.0625rem]">Luxury redefined.</span>
                <span class="mt-2.5 block text-[2rem] sm:text-[2.6875rem]">Asia rediscovered.</span>
            </h2>
            <p class="mt-5 max-w-[33rem] text-lg leading-[1.3] text-white max-sm:mx-auto max-sm:text-center lg:text-xl">At Go Asian Tours, we believe that travel is not just about places—it’s about deep experiences, rich stories, and personal transformation. With a passion for excellence and an eye for detail, we specialize in bespoke luxury tours that blend authentic local insights with world-class hospitality.</p>
        </div>
    </section>

    <section class="gat-section-grey py-16 text-center lg:h-[26.125rem] lg:py-[5.6rem]" aria-labelledby="process-title">
        <div class="container-x">
            <h2 id="process-title" class="font-display uppercase leading-none text-ink">
                <span class="block text-2xl font-normal sm:text-[2.0625rem]">Why travelers like</span>
                <span class="mt-5 block text-[2.25rem] font-medium sm:text-[3.4375rem]">Our seamless process</span>
            </h2>
            <p class="mx-auto mt-[1.9rem] max-w-[51.6rem] text-lg leading-[1.25] lg:text-2xl">Planning your luxury journey should be just as enjoyable as the trip itself. That’s why we’ve designed a simple, stress-free 5-step process to guide you from inspiration to unforgettable experiences.</p>
        </div>
    </section>

    @foreach($whyRows as [$lead, $main, $body])
        @php $flip = $loop->even; $n = $loop->iteration; @endphp
        <section class="{{ $flip ? 'gat-section-grey' : 'bg-white' }} py-14 lg:h-[55rem] lg:py-[5.6rem]" aria-labelledby="row-{{ $n }}">
            <div class="container-x relative grid items-center gap-10 lg:grid-cols-2 lg:gap-0">
                {{-- pale number at the photo's top corner, on the text side --}}
                <img src="{{ asset('images/site/why-num-0'.$n.'.svg') }}" alt="" width="{{ $whyNum[$n - 1][0] }}" height="{{ $whyNum[$n - 1][1] }}" loading="lazy"
                     class="absolute top-0 hidden h-auto lg:block {{ $flip ? 'left-1/2' : 'right-[calc(50%+0.3rem)]' }}" style="width: {{ $whyNum[$n - 1][0] }}px">
                <div class="{{ $flip ? 'lg:order-2 lg:pl-[5.6rem]' : 'lg:pr-10' }}">
                    <div class="mobile-center">
                        <img src="{{ asset('images/site/why-icon-'.$n.'.svg') }}" alt="" width="180" height="180" class="size-32 max-lg:mx-auto lg:size-[11.25rem]" loading="lazy">
                        <h3 id="row-{{ $n }}" class="mt-6 font-display font-medium uppercase leading-[1.14] text-ink lg:mt-[0.4rem]">
                            <span class="block text-2xl sm:text-[2.0625rem]">{{ $lead }}</span><span class="block text-[2rem] sm:text-[2.6875rem]">{{ $main }}</span></h3>
                        <p class="mt-6 max-w-[32.6rem] text-lg leading-[1.14] max-lg:mx-auto lg:pl-[0.3rem] lg:text-xl">{{ $body }}</p>
                        <button type="button" class="mt-10 inline-flex min-h-[3.125rem] min-w-[14.375rem] items-center justify-center gap-3 border border-[#5b5b5b] px-[1.875rem] font-display text-[0.9375rem] font-light uppercase text-[#5b5b5b] transition hover:border-brand-copper hover:text-brand-copper-dark lg:mt-16"
                                data-title="Request a quote" @click="$store.modal.show({...$el.dataset})">Request a quote <x-icon name="arrow-right" class="size-3.5"/></button>
                    </div>
                </div>
                @if($img = $photo('gat-why-row-'.$n))
                    <x-picture :path="$img->path" :alt="$img->alt ?? ''" sizes="(min-width: 1024px) 41rem, 100vw" class="h-[26rem] w-full object-cover sm:h-[36rem] lg:h-[43.75rem] {{ $flip ? 'lg:order-1' : '' }}"/>
                @endif
            </div>
        </section>
    @endforeach

    @include('partials.gat.partners')
    @include('partials.gat.testimonials', ['testimonials' => $testimonials])
    @include('partials.gat.newsletter', ['newsletterPhoto' => 'gat-band-falls'])
    @include('partials.gat.request-quote')
@endsection
@section('flush_footer', '1')
@section('dark_header', '1')
