@extends('layouts.app')

{{-- /destinations, laid out like goasiantours.com/destinations/ (copied 2026-12-07): white headline block, the four large country
     tiles (2 x 2), "Where Will Your Journey Begin?", then one row per featured country (Japan, Vietnam, Thailand, Singapore, as on
     the source), alternating grey (text left) and white (places carousel left), then Exclusive Offers, the GoAsianTours Standard
     and the reviews. The row text is Destination::overview (Admin > Destinations > "Text on the Destinations page"). --}}
@section('solid_header', '1')
@php $media = fn (string $stem) => \App\Models\Media::byStem($stem); @endphp
@section('content')
<section class="bg-white pb-16 pt-14 text-center lg:pb-[3.75rem] lg:pt-[5.4rem]" aria-labelledby="hero-title">
    <div class="container-x">
        <img src="{{ asset('images/site/ornament-diamond.png') }}" alt="" width="60" height="53" class="gat-ornament mb-8 w-[50px] lg:mb-[3.4rem]">
        <h1 id="hero-title" class="mx-auto max-w-[52rem] text-[2rem] font-light uppercase leading-[1.3] [text-wrap:wrap] text-brand-pine-dark sm:text-5xl lg:text-[3.4375rem]">Discover Asia One Remarkable Destination at a Time</h1>
        <p class="mx-auto mt-8 max-w-[49.4rem] text-lg leading-normal sm:text-xl">Asia is a continent of contrasts, where ancient traditions meet modern luxury, and every destination offers something extraordinary.</p>
        <button type="button" class="btn btn-outline mt-12 min-w-[17.5rem] border-ink/40 text-2xl text-ink-soft" @click="$store.modal.show()">Get Quote <x-icon name="arrow-right" class="size-5"/></button>
    </div>
</section>

<section aria-label="Featured destinations" class="grid gap-2.5 sm:grid-cols-2">
    @foreach($tiles as $d)
        <a href="{{ route('destinations.show', $d->slug) }}" class="gat-tile h-80 bg-brand-pine sm:h-[28rem] lg:h-[37.5rem]">
            @if($p = ($media('gat-destpage-'.$d->slug) ?? $media('gat-dest-'.$d->slug))?->path ?? $d->image)<x-picture :path="$p" alt="" sizes="(min-width: 640px) 50vw, 100vw" class="h-full w-full object-cover"/>@endif
            <span class="absolute bottom-8 left-[1.875rem] z-10 lg:bottom-10">
                <span class="block font-display text-[1.75rem] font-light uppercase leading-tight">{{ $d->name }}</span>
                <span class="mt-4 inline-flex min-h-[3.25rem] min-w-[13.5rem] items-center justify-center gap-2 border border-white px-7 font-display text-lg font-light uppercase">Explore <x-icon name="arrow-right" class="size-4"/></span>
            </span>
        </a>
    @endforeach
</section>

<section class="gat-section-grey pb-6 pt-20 lg:pt-[7.4rem]" aria-labelledby="begin-title">
    <div class="container-x text-center">
        <h2 id="begin-title" class="gat-h2 !text-brand-pine-dark">Where Will Your Journey Begin?</h2>
        <p class="mx-auto mt-5 max-w-[61.25rem] text-lg leading-normal sm:text-xl">At Go Asian Tours, our destinations are more than places — they are immersive experiences filled with beauty, history, luxury, and meaning. Whether you’re seeking ancient temples, modern cities, white-sand beaches, or serene mountains, we help you uncover the soul of Asia with style and sophistication.</p>
    </div>
</section>

@foreach($tiles as $n => $d)
    @php $grey = $n % 2 === 0; $places = $d->placeList(); $imgs = $d->place_images ?? []; @endphp
    <section class="{{ $grey ? 'gat-section-grey lg:pb-[1.4rem] lg:pt-[3.3rem]' : 'bg-white lg:pb-[8.9rem] lg:pt-[8.9rem]' }} pb-12 pt-12" aria-labelledby="row-{{ $d->slug }}">
        <div class="container-x grid gap-8 lg:items-start lg:gap-8 {{ $grey ? 'lg:grid-cols-[14.6rem_1fr]' : 'lg:grid-cols-[1fr_14.6rem]' }}">
            <div class="mobile-center {{ $grey ? '' : 'lg:order-2' }} lg:pt-[4.4rem]">
                <h3 id="row-{{ $d->slug }}" class="font-display text-[1.875rem] font-light uppercase leading-tight"><a href="{{ route('destinations.show', $d->slug) }}" class="hover:text-brand-copper">{{ $d->name }}</a></h3>
                @if($text = $d->overview ?: $d->tagline)<p class="mt-3 text-lg leading-normal">{{ $text }}</p>@endif
                <button type="button" class="btn btn-outline btn-sm mt-12 min-h-[3.125rem] border-ink/40 px-[1.875rem] text-xl text-ink-soft" data-title="Plan your {{ $d->name }} journey" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote</button>
            </div>
            <div class="min-w-0">
                <div id="row-arrows-{{ $d->slug }}" class="mb-[4.625rem] justify-end max-lg:hidden"></div>
                @if($places)
                    <div data-carousel="all" data-carousel-arrows="#row-arrows-{{ $d->slug }}" class="flex snap-x snap-mandatory gap-2.5 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        @foreach($places as [$name, $note])
                            <a href="{{ route('destinations.show', $d->slug) }}" class="group flex w-[80%] shrink-0 snap-start flex-col bg-brand-pine text-white sm:w-[calc(50%-0.32rem)] lg:w-[calc(33.333%-0.42rem)]">
                                <span class="block h-60 overflow-hidden bg-brand-frost sm:h-[18.75rem]">@if($p = $imgs[$name] ?? null)<x-picture :path="$p" alt="" sizes="(min-width: 1024px) 22rem, 80vw" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif</span>
                                <span class="block px-4 pb-5 pt-5">
                                    <span class="flex items-center gap-2 font-display text-lg font-medium leading-none">{{ $name }}, {{ $d->name }} <x-icon name="arrow-right" class="ml-2 size-6 font-light"/></span>
                                    @if($note)<span class="mt-3 block text-[0.9375rem] font-light leading-tight">{{ $note }}</span>@endif
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endforeach

@include('partials.gat.offer-band')
@include('partials.gat.standard')
@include('partials.gat.testimonials', ['testimonials' => $testimonials])
@endsection

@section('flush_footer', '1')
