@extends('layouts.app')

{{-- One country, laid out like goasiantours.com/destinations/{country}/ (copied 2026-12-07): survey hero "Experience X" with the
     trust badges, Top Packages in X (the source's order), Best Places to Visit in X, Exclusive Offers, reviews, partners,
     articles, request a quote. --}}
@php
    $places = $destination->placeList();
    $placeImages = $destination->place_images ?? [];
    $countryIntro = trim(html_entity_decode(strip_tags((string) $destination->description), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: $destination->summary;
@endphp
@section('content')
@include('partials.gat.survey-hero', ['image' => $destination->image, 'title' => 'Experience '.$destination->name, 'text' => $countryIntro])

{{-- TOP PACKAGES (in the source's order) --}}
<section class="gat-section-grey py-20 lg:pb-24 lg:pt-[3.75rem]" aria-labelledby="pk-title">
    <div class="container-x">
        <img src="{{ asset('images/site/ornament-diamond-lg.svg') }}" alt="" width="148" height="131" loading="lazy" class="gat-ornament mb-8 w-24 lg:mb-[3.1rem] lg:w-[148px]">
        <h2 id="pk-title" class="gat-h2 text-center">Top Packages in {{ $destination->name }}</h2>
        @if($packages->isNotEmpty())
            <div class="mt-12 grid gap-[1.875rem] sm:grid-cols-2 lg:mt-[5.6rem] lg:grid-cols-3">
                @foreach($packages as $p)<x-gat-package-card :package="$p"/>@endforeach
            </div>
        @else
            <p class="mx-auto mt-8 max-w-xl text-center text-lg">Tell us what you would like to see in {{ $destination->name }} and we will design a private journey around you.</p>
            <p class="mt-6 text-center"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Quote</button></p>
        @endif
    </div>
</section>

{{-- BEST PLACES TO VISIT: three cards visible, square arrows right of the title, bars under the cards --}}
@if($places)
<section class="bg-white py-20 lg:pb-20 lg:pt-[5.6rem]" aria-labelledby="places-title">
    <div class="container-x">
        <div class="relative text-center">
            <h2 id="places-title" class="gat-h2">{{ $destination->places_title ?: 'Best Places to Visit in '.$destination->name }}</h2>
            @if($destination->places_intro)<p class="mx-auto mt-3 max-w-2xl text-lg sm:text-[1.3125rem]">{{ $destination->places_intro }}</p>@endif
            <div id="places-arrows" class="absolute right-0 top-1 max-lg:hidden"></div>
        </div>
        <div data-carousel="all" data-carousel-arrows="#places-arrows" class="mt-10 flex snap-x snap-mandatory gap-2.5 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:mt-14">
            @foreach($places as [$name, $note])
                <figure class="flex w-[80%] shrink-0 snap-start flex-col sm:w-[calc(50%-0.32rem)] lg:w-[calc(33.333%-0.42rem)]">
                    <div class="h-60 overflow-hidden bg-brand-frost sm:h-[18.75rem]">
                        @if($p = $placeImages[$name] ?? null)<x-picture :path="$p" sizes="(min-width: 1024px) 30vw, 80vw" class="h-full w-full object-cover"/>@endif
                    </div>
                    <figcaption class="flex-1 bg-brand-pine px-4 pb-5 pt-5 text-white">
                        <span class="flex items-center gap-2 font-display text-lg font-medium leading-none">{{ $name }}, {{ $destination->name }} <x-icon name="arrow-right" class="size-4"/></span>
                        @if($note)<span class="mt-3 block text-[0.9375rem] font-light leading-tight">{{ $note }}</span>@endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
        <p class="mt-10 text-center"><button type="button" class="btn btn-primary min-w-[15.6rem]" data-title="Plan your {{ $destination->name }} journey" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote <x-icon name="arrow-right" class="size-4"/></button></p>
    </div>
</section>
@endif

@include('partials.gat.offer-band')
@include('partials.gat.testimonials', ['testimonials' => $testimonials, 'reviewsPhoto' => $destination->reviews_image])
@include('partials.gat.partners')
@include('partials.gat.articles', ['posts' => $posts])
@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
