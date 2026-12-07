@extends('layouts.app')

{{-- /destinations, laid out like goasiantours.com/destinations/ (copied 2026-12-07): headline, consult strip, the four large
     country tiles, then "Where Will Your Journey Begin?" with one row per country (its blurb and highlight places). --}}
@section('solid_header', '1')
@php $media = fn (string $stem) => \App\Models\Media::byStem($stem); @endphp
@section('content')
<section class="bg-white py-16 text-center sm:py-20" aria-labelledby="hero-title">
    <div class="container-x max-w-3xl">
        <img src="{{ asset('images/site/ornament-diamond.png') }}" alt="" width="60" height="53" class="gat-ornament mb-6 w-12">
        <h1 id="hero-title" class="uppercase text-[2rem] leading-tight sm:text-5xl">Discover Asia One Remarkable Destination at a Time</h1>
        <p class="mx-auto mt-6 max-w-xl text-ink-soft">Asia is a continent of contrasts, where ancient traditions meet modern luxury, and every destination offers something extraordinary.</p>
        <button type="button" class="btn btn-outline mt-8" @click="$store.modal.show()">Get Quote <x-icon name="arrow-right" class="size-4"/></button>
    </div>
</section>
@include('partials.gat.consult-strip')

<section aria-label="Featured destinations" class="grid gap-2 sm:grid-cols-2">
    @foreach($tiles as $d)
        <a href="{{ route('destinations.show', $d->slug) }}" class="gat-tile h-80 bg-brand-pine sm:h-[28rem]">
            @if($p = $media('gat-dest-'.$d->slug)?->path ?? $d->image)<x-picture :path="$p" alt="" sizes="(min-width: 640px) 50vw, 100vw" class="h-full w-full object-cover"/>@endif
            <span class="absolute bottom-8 left-6 z-10">
                <span class="block font-display text-2xl uppercase">{{ $d->name }}</span>
                <span class="mt-3 inline-flex items-center gap-2 border border-white px-6 py-2 font-display text-sm uppercase">Explore <x-icon name="arrow-right" class="size-4"/></span>
            </span>
        </a>
    @endforeach
</section>

<section class="gat-section-grey py-20 sm:py-24" aria-labelledby="begin-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'begin-title', 'title' => 'Where Will Your Journey Begin?',
            'intro' => 'At Go Asian Tours, our destinations are more than places — they are immersive experiences filled with beauty, history, luxury, and meaning. Whether you’re seeking ancient temples, modern cities, white-sand beaches, or serene mountains, we help you uncover the soul of Asia with style and sophistication.'])
        <div class="mt-14 space-y-14">
            @foreach($destinations as $d)
                @php $places = $d->placeList(); $imgs = $d->place_images ?? []; @endphp
                <article class="grid gap-6 lg:grid-cols-[15rem_1fr] lg:items-start" aria-labelledby="dest-{{ $d->slug }}">
                    <div class="mobile-center">
                        <h3 id="dest-{{ $d->slug }}" class="font-display text-2xl uppercase"><a href="{{ route('destinations.show', $d->slug) }}" class="hover:text-brand-copper">{{ $d->name }}</a></h3>
                        @if($d->tagline)<p class="mt-3 text-sm text-ink-soft">{{ $d->tagline }}</p>@endif
                        <p class="mt-2 text-xs text-ink-soft">{{ $d->packages_count }} {{ \Illuminate\Support\Str::plural('package', $d->packages_count) }}</p>
                        <div class="mt-5 flex flex-wrap gap-2 max-lg:justify-center">
                            <a href="{{ route('destinations.show', $d->slug) }}" class="btn btn-teal btn-sm">Explore <span class="sr-only">{{ $d->name }}</span></a>
                            <button type="button" class="btn btn-primary btn-sm" data-title="Plan your {{ $d->name }} journey" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote</button>
                        </div>
                    </div>
                    @if($places)
                        <div data-carousel="all" class="flex min-w-0 snap-x snap-mandatory gap-2 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                            @foreach($places as [$name, $note])
                                <figure class="w-48 shrink-0 snap-start sm:w-56">
                                    <div class="aspect-[4/5] overflow-hidden bg-brand-frost">@if($p = $imgs[$name] ?? null)<x-picture :path="$p" sizes="14rem" class="h-full w-full object-cover"/>@endif</div>
                                    <figcaption class="mt-2 text-sm font-bold">{{ $name }}@if($note)<span class="block text-xs font-normal text-ink-soft">{{ $note }}</span>@endif</figcaption>
                                </figure>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>

@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
