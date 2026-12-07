{{-- Package page, laid out like goasiantours.com/package/* (copied 2026-12-07): photo hero with the title, intro and GET QUOTE;
     pine bar with duration and price; consult strip; "Itinerary" intro; tabs Itinerary Details / Tour Highlights / Overnights /
     Package Includes / Map (day timeline with a photo per day); "Enquire Now" form on a pine band; the GoAsianTours Standard,
     testimonials (only when switched on), articles and request a quote. The source's "People going: 500+ Booked", ratings
     and trust badges are not shown until confirmed (CONTENT_TO_CONFIRM.md). --}}
@extends('layouts.app')

@php
    $p = $package;
    $cover = \App\Models\Media::forPath($p->coverPath());
    $days = array_values($p->itinerary ?? []);
    $highlights = array_values(array_filter($p->highlights ?? [], fn ($h) => is_array($h) && (($h['title'] ?? '') !== '' || ! empty($h['items']))));
    $overnights = array_values($p->overnights ?? []);
    $includes = array_values(array_filter((array) $p->inclusions));
    $duration = ($p->nights + 1).' Days / '.$p->nights.' Night'.($p->nights === 1 ? '' : 's');
    $tabs = array_filter([
        'itinerary' => $days ? 'Itinerary Details' : null,
        'highlights' => $highlights ? 'Tour Highlights' : null,
        'overnights' => $overnights ? 'Overnights' : null,
        'includes' => $includes ? 'Package Includes' : null,
        'map' => $p->map_image ? 'Map' : null,
    ]);
@endphp

@if($cover)
    @push('head')
        <link rel="preload" as="image" href="{{ $cover->url(1280) }}" imagesrcset="{{ $cover->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif

@section('content')
<section class="relative isolate overflow-hidden pb-16 pt-32 text-white sm:pb-20 sm:pt-44" aria-labelledby="pkg-title">
    @if($cover)<x-picture :path="$cover->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-pine-dark/80 via-brand-pine-dark/55 to-brand-pine-dark/25" aria-hidden="true"></div>
    <div class="container-x">
        <div class="max-w-3xl mobile-center">
            @if($p->destination)<p class="gat-eyebrow on-dark"><a href="{{ route('destinations.show', $p->destination->slug) }}" class="hover:text-brand-clay">{{ $p->destination->name }}</a></p>@endif
            <h1 id="pkg-title" class="mt-3 uppercase text-white text-[2rem] leading-tight sm:text-5xl">{{ $p->title }}</h1>
            @if($p->subtitle)<p class="mt-3 font-display text-lg text-white/90">{{ $p->subtitle }}</p>@endif
            @if($p->summary)<p class="mt-4 text-white/90">{{ $p->summary }}</p>@endif
            <button type="button" class="btn btn-outline-light mt-8" data-title="Get a quote: {{ $p->title }}"
                    @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get Quote</button>
        </div>
    </div>
</section>

<div class="bg-brand-pine text-white">
    <dl class="container-x grid gap-6 py-8 sm:grid-cols-2 sm:divide-x sm:divide-white/20">
        <div class="flex items-center gap-4 sm:justify-center"><x-icon name="clock" class="size-9 text-white/80"/><div><dt class="font-display text-lg uppercase">Duration</dt><dd class="font-display text-2xl text-brand-clay">{{ $duration }}</dd></div></div>
        <div class="flex items-center gap-4 sm:justify-center"><x-icon name="tag" class="size-9 text-white/80"/><div><dt class="font-display text-lg uppercase">Price</dt><dd class="font-display text-2xl text-brand-clay">{{ $p->price_from ? 'From $'.number_format($p->price_from) : 'On request' }}</dd></div></div>
    </dl>
</div>
@include('partials.gat.consult-strip')

<section class="gat-section-grey py-14 text-center sm:py-16" aria-labelledby="itin-title">
    <div class="container-x max-w-2xl">
        <h2 id="itin-title" class="gat-h2">Itinerary</h2>
        @if($p->itinerary_intro)<p class="mt-5 text-ink-soft sm:text-lg">{{ $p->itinerary_intro }}</p>@endif
    </div>
</section>

@if($tabs)
<section class="bg-white py-14 sm:py-16" x-data="{ tab: '{{ array_key_first($tabs) }}' }" aria-label="Package details">
    <div class="container-x">
        <div role="tablist" aria-label="Package details" class="flex gap-2 overflow-x-auto pb-1 [scrollbar-width:none] sm:grid sm:grid-cols-[repeat(var(--n),minmax(0,1fr))]" style="--n: {{ count($tabs) }}">
            @foreach($tabs as $key => $label)
                <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" :aria-selected="tab === '{{ $key }}'" @click="tab = '{{ $key }}'"
                        class="shrink-0 px-5 py-3 font-display text-[0.82rem] uppercase text-white transition" :class="tab === '{{ $key }}' ? 'bg-brand-teal' : 'bg-brand-pine hover:bg-brand-teal'">{{ $label }}</button>
            @endforeach
        </div>

        @if($days)
            <div id="panel-itinerary" role="tabpanel" aria-labelledby="tab-itinerary" x-show="tab === 'itinerary'" class="mt-10">
                <h3 class="text-3xl">Itinerary Details</h3>
                <ol class="gat-timeline mt-8 space-y-6">
                    @foreach($days as $n => $d)
                        <li class="grid gap-4 md:grid-cols-[4.75rem_1fr_1fr] md:gap-x-10">
                            <p class="relative font-display text-sm uppercase md:mt-6 md:after:absolute md:after:left-[4.75rem] md:after:top-1/2 md:after:h-px md:after:w-7 md:after:bg-brand-clay">Day {{ $n + 1 }}</p>
                            <div class="aspect-[16/9] overflow-hidden bg-brand-frost md:ml-6">
                                @if($img = $d['images'][0] ?? null)<x-picture :path="$img" sizes="(min-width: 768px) 30rem, 100vw" class="h-full w-full object-cover"/>@endif
                            </div>
                            <div>
                                <h4 class="font-display text-lg uppercase tracking-wide">{{ $d['title'] ?? '' }}</h4>
                                <div class="mt-3 space-y-3 text-sm text-ink-soft">@foreach(preg_split('/\n{2,}/', trim((string) ($d['body'] ?? ''))) as $para)<p>{!! nl2br(e($para)) !!}</p>@endforeach</div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        @if($highlights)
            <div id="panel-highlights" role="tabpanel" aria-labelledby="tab-highlights" x-show="tab === 'highlights'" x-cloak class="mt-10 space-y-12">
                <h3 class="text-3xl">Tour Highlights</h3>
                @foreach($highlights as $h)
                    <div class="grid gap-6 lg:grid-cols-[1fr_1.2fr] lg:items-center">
                        <div>
                            <h4 class="font-display text-lg uppercase tracking-wide">{{ $h['title'] ?? '' }}</h4>
                            @if(! empty($h['items']))
                                <ul class="mt-3 space-y-1.5 text-sm text-ink-soft">@foreach($h['items'] as $i)<li class="flex gap-2"><span class="mt-[0.55em] size-1.5 shrink-0 rounded-full bg-brand-clay"></span>{{ $i }}</li>@endforeach</ul>
                            @elseif(! empty($h['text']))<p class="mt-3 text-sm text-ink-soft">{{ $h['text'] }}</p>@endif
                        </div>
                        @php $imgs = array_values(array_filter($h['images'] ?? [($h['image'] ?? null)])); @endphp
                        @if($imgs)
                            <div class="grid grid-cols-{{ count($imgs) > 1 ? 2 : 1 }} gap-2">
                                @foreach(array_slice($imgs, 0, 2) as $img)<div class="aspect-[4/3] overflow-hidden bg-brand-frost"><x-picture :path="$img" sizes="(min-width: 1024px) 20rem, 50vw" class="h-full w-full object-cover"/></div>@endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if($overnights)
            <div id="panel-overnights" role="tabpanel" aria-labelledby="tab-overnights" x-show="tab === 'overnights'" x-cloak class="mt-10">
                <h3 class="text-3xl">Accommodations</h3>
                <ul class="mt-6 divide-y divide-ink/10 border-y border-ink/10">
                    @foreach($overnights as $o)
                        <li class="flex flex-wrap items-baseline justify-between gap-2 py-4">
                            <span class="font-display text-lg uppercase">{{ $o['place'] ?? '' }}</span>
                            <span class="text-sm text-ink-soft">@if(! empty($o['nights'])){{ $o['nights'] }} {{ \Illuminate\Support\Str::plural('Night', (int) $o['nights']) }}@endif @if(! empty($o['text'])) · {{ $o['text'] }}@endif</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($includes)
            <div id="panel-includes" role="tabpanel" aria-labelledby="tab-includes" x-show="tab === 'includes'" x-cloak class="mt-10">
                <h3 class="text-3xl">Package Includes</h3>
                <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach($includes as $i)
                        <li class="flex items-start gap-3"><span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-brand-copper text-white"><x-icon name="check" class="size-3"/></span>{{ $i }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($p->map_image)
            <div id="panel-map" role="tabpanel" aria-labelledby="tab-map" x-show="tab === 'map'" x-cloak class="mt-10">
                <h3 class="text-3xl">Map</h3>
                <div class="mt-6 max-w-3xl"><x-picture :path="$p->map_image" sizes="(min-width: 768px) 48rem, 100vw" class="h-auto w-full"/></div>
            </div>
        @endif
    </div>
</section>
@endif

<section id="enquire" class="scroll-mt-24 bg-brand-pine py-14 sm:py-16" aria-labelledby="enquire-title">
    <div class="container-x">
        <div class="bg-white px-5 py-10 sm:px-10">
            <div class="mx-auto max-w-xl">
                <h2 id="enquire-title" class="gat-h2 text-center">Enquire Now</h2>
                <p class="mt-2 text-center text-lg">Check availability and start your booking...</p>
                <div class="mt-8"><x-enquiry-form form-id="package-quote" form-name="package_quote" :package="$p" :extras="true"/></div>
            </div>
        </div>
    </div>
</section>

@include('partials.gat.standard')
@include('partials.gat.testimonials', ['testimonials' => $testimonials])

@if($related->isNotEmpty())
<section class="gat-section-grey py-20 sm:py-24" aria-labelledby="related-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'related-title', 'ornament' => 'diamond', 'title' => 'More '.($p->destination?->name ?? '').' Packages'])
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($related as $r)<x-gat-package-card :package="$r"/>@endforeach
        </div>
    </div>
</section>
@endif

@include('partials.gat.articles', ['posts' => $posts])
@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
