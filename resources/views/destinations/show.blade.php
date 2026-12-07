@extends('layouts.app')

{{-- One country, laid out like goasiantours.com/destinations/{country}/ (copied 2026-12-07): survey hero "Experience X", consult
     strip, Top Packages in X, Best Places to Visit in X, Exclusive Offers, testimonials (only when switched on), partners,
     articles, request a quote. --}}
@php
    $places = $destination->placeList();
    $placeImages = $destination->place_images ?? [];
    $countryIntro = trim(html_entity_decode(strip_tags((string) $destination->description), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: $destination->summary;
@endphp
@section('content')
@include('partials.gat.survey-hero', ['image' => $destination->image, 'title' => 'Experience '.$destination->name, 'text' => $countryIntro])
@include('partials.gat.consult-strip')

{{-- TOP PACKAGES --}}
<section class="gat-section-grey py-20 sm:py-24" aria-labelledby="pk-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'pk-title', 'ornament' => 'diamond', 'title' => 'Top Packages in '.$destination->name])
        @if($packages->isNotEmpty())
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($packages as $p)<x-gat-package-card :package="$p"/>@endforeach
            </div>
        @else
            <p class="mx-auto mt-8 max-w-xl text-center text-ink-soft">Tell us what you would like to see in {{ $destination->name }} and we will design a private journey around you.</p>
            <p class="mt-6 text-center"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Quote</button></p>
        @endif
    </div>
</section>

{{-- BEST PLACES TO VISIT --}}
@if($places)
<section class="bg-white py-20 sm:py-24" aria-labelledby="places-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'places-title', 'title' => $destination->places_title ?: 'Best Places to Visit in '.$destination->name, 'intro' => $destination->places_intro])
        <div data-carousel="all" class="mt-10 flex snap-x snap-mandatory gap-2 overflow-x-auto pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach($places as [$name, $note])
                <figure class="flex w-[80%] shrink-0 snap-start flex-col sm:w-[calc(50%-0.25rem)] lg:w-[calc(33.333%-0.35rem)]">
                    <div class="aspect-[4/3] overflow-hidden bg-brand-frost">
                        @if($p = $placeImages[$name] ?? null)<x-picture :path="$p" sizes="(min-width: 1024px) 30vw, 80vw" class="h-full w-full object-cover"/>@endif
                    </div>
                    <figcaption class="flex-1 bg-brand-pine px-4 py-3 text-white">
                        <span class="block font-bold">{{ $name }}, {{ $destination->name }}</span>
                        @if($note)<span class="mt-1 block text-xs text-white/80">{{ $note }}</span>@endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
        <p class="mt-8 text-center"><button type="button" class="btn btn-primary" data-title="Plan your {{ $destination->name }} journey" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote <x-icon name="arrow-right" class="size-4"/></button></p>
    </div>
</section>
@endif

@include('partials.gat.offer-band')
@include('partials.gat.testimonials', ['testimonials' => $testimonials])
@include('partials.gat.partners')
@include('partials.gat.articles', ['posts' => $posts])
@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
