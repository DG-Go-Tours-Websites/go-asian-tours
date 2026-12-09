{{-- Package page, laid out like goasiantours.com/package/* (copied 2026-12-07): photo hero with the title (one line), intro,
     GET QUOTE and the trust badges; pine bar with Duration, Price and People going (drawn icons, diagonal dividers);
     "Package Itinerary" intro; tabs Itinerary Details / Tour Highlights / Overnights / Package Includes / Map (day timeline with a
     photo per day); "Enquire Now" form on a pine band; the GoAsianTours Standard, reviews, the newsletter band, articles and
     request a quote. Trust badges and "N+ Booked" are copied from the source (CONTENT_TO_CONFIRM.md). --}}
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
<section class="relative isolate flex flex-col justify-center overflow-hidden pb-14 pt-32 text-white lg:min-h-[35.6rem] lg:pb-12 lg:pt-36" aria-labelledby="pkg-title">
    @if($cover)<x-picture :path="$cover->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-pine-dark/75 via-brand-pine-dark/45 to-brand-pine-dark/15" aria-hidden="true"></div>
    <div class="container-x">
        <div class="mobile-center">
            <h1 id="pkg-title" class="text-[2rem] font-light uppercase leading-tight text-white sm:text-5xl lg:text-[3.4375rem]">{{ $p->title }}</h1>
            @if($p->summary)<p class="mt-1 max-w-[66rem] text-lg leading-normal">{{ $p->summary }}</p>@endif
            <button type="button" class="btn btn-outline-light mt-6 min-w-[11.75rem]" data-title="Get a quote: {{ $p->title }}"
                    @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get Quote</button>
            @include('partials.gat.trust-badges', ['class' => 'mt-8 max-lg:justify-center'])
        </div>
    </div>
</section>

@php
    $stats = array_filter([
        ['stat-duration.png', 'Duration', $duration, false],
        ['stat-price.png', 'Price', $p->price_from ? '$'.number_format($p->price_from) : 'On request', true],
        $p->booked ? ['stat-people.png', 'People going', $p->booked, false] : null,
    ]);
@endphp
<div class="bg-brand-pine text-white">
    <dl class="container-x flex flex-col gap-6 py-8 sm:flex-row sm:items-center sm:justify-between lg:min-h-[11.5rem] lg:py-4">
        @foreach(array_values($stats) as $n => [$icon, $label, $value, $big])
            @if($n)<img src="{{ asset('images/site/stat-divider.png') }}" alt="" width="101" height="155" class="hidden h-[9.7rem] w-auto lg:block" aria-hidden="true">@endif
            <div class="flex items-center gap-4 sm:min-w-0">
                <img src="{{ asset('images/site/'.$icon) }}" alt="" width="85" height="73" class="h-auto w-[4.3rem] shrink-0">
                <div><dt class="font-display text-2xl font-medium uppercase leading-tight">{{ $label }}</dt><dd class="{{ $big ? 'text-[2.1875rem]' : 'text-3xl' }} font-medium leading-normal text-brand-clay">{{ $value }}</dd></div>
            </div>
        @endforeach
    </dl>
</div>

<section class="gat-section-grey py-14 text-center lg:pb-[4.6rem] lg:pt-[3.75rem]" aria-labelledby="itin-title">
    <div class="container-x">
        <h2 id="itin-title" class="gat-h2 xl"><span class="gat-lead">Package</span>Itinerary</h2>
        @if($p->itinerary_intro)<p class="mx-auto mt-8 max-w-[41.25rem] text-lg leading-[1.2] sm:text-[1.375rem]">{{ $p->itinerary_intro }}</p>@endif
    </div>
</section>

@if($tabs)
<section class="bg-white py-14 lg:pb-24 lg:pt-[4.7rem]" x-data="{ tab: '{{ array_key_first($tabs) }}' }" aria-label="Package details">
    <div class="container-x">
        <div role="tablist" aria-label="Package details" class="flex gap-2.5 overflow-x-auto pb-1 [scrollbar-width:none] sm:grid sm:grid-cols-[repeat(var(--n),minmax(0,1fr))]" style="--n: {{ count($tabs) }}">
            @foreach($tabs as $key => $label)
                <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" :aria-selected="tab === '{{ $key }}'" @click="tab = '{{ $key }}'"
                        class="min-h-[3.375rem] shrink-0 px-6 py-3 text-base uppercase text-white transition" :class="tab === '{{ $key }}' ? 'bg-brand-teal' : 'bg-brand-pine hover:bg-brand-teal'">{{ $label }}</button>
            @endforeach
        </div>

        @if($days)
            <div id="panel-itinerary" role="tabpanel" aria-labelledby="tab-itinerary" x-show="tab === 'itinerary'" class="mt-10 lg:mt-16">
                <h3 class="text-3xl font-normal lg:text-[2.1875rem]">Itinerary Details</h3>
                <ol class="gat-timeline mt-8 space-y-8 lg:mt-14">
                    @foreach($days as $n => $d)
                        <li class="grid gap-4 md:grid-cols-[4.75rem_1fr_1fr] md:gap-x-10 lg:grid-cols-[4.75rem_39.4rem_1fr]">
                            <p class="relative pl-2.5 text-lg font-medium md:mt-6 md:after:absolute md:after:left-[4.75rem] md:after:top-1/2 md:after:h-px md:after:w-7 md:after:bg-brand-clay">Day {{ $n + 1 }}</p>
                            <div class="aspect-[16/9] overflow-hidden bg-brand-frost md:ml-6">
                                @if($img = $d['images'][0] ?? null)<x-picture :path="$img" sizes="(min-width: 768px) 30rem, 100vw" class="h-full w-full object-cover"/>@endif
                            </div>
                            <div>
                                <h4 class="font-display text-[1.375rem] font-normal uppercase leading-tight">{{ $d['title'] ?? '' }}</h4>
                                <div class="mt-5 space-y-3">@foreach(preg_split('/\n{2,}/', trim((string) ($d['body'] ?? ''))) as $para)<p>{!! nl2br(e($para)) !!}</p>@endforeach</div>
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

<section id="enquire" class="scroll-mt-24 bg-brand-pine py-14 sm:py-[3.75rem]" aria-labelledby="enquire-title">
    <div class="container-x">
        <div class="bg-white px-5 py-10 sm:px-10 lg:p-[5.625rem]">
            <div class="mx-auto max-w-[41.875rem]">
                <h2 id="enquire-title" class="gat-h2 text-center lg:!text-[3.125rem]">Enquire Now</h2>
                <p class="mt-2 text-center text-xl text-brand-pine-dark sm:text-[1.6875rem]">Check availability and start your booking...</p>
                <div class="mt-8 lg:mt-[4.5rem]"><x-enquiry-form form-id="package-quote" form-name="package_quote" :package="$p" :extras="true" submit-label="Submit Enquiry"/></div>
            </div>
        </div>
    </div>
</section>

@include('partials.gat.standard')
@include('partials.gat.testimonials', ['testimonials' => $testimonials])

@include('partials.gat.newsletter')

@include('partials.gat.articles', ['posts' => $posts])
@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
