@extends('layouts.app')

{{-- Home page copied from goasiantours.com (design, layout and text, 2026-12-07). Sections in the source order: hero slideshow with
     the destination picker and city ticker, consult strip, The GoAsianTours Difference, Unlock the Essence of Asia (travel styles),
     Explore Asia's Finest Destinations, Featured Packages, Exclusive Offers, the GoAsianTours Standard, testimonials (only when
     switched on), gallery, Our Story, partners, articles, request a quote. --}}
@php
    $media = fn (string $stem) => \App\Models\Media::byStem($stem);
    $hero = $heroSlides->first() ?? \App\Models\Media::forPath($page->data['hero_image'] ?? null);
    $cities = ['Tokyo Japan', 'Bangkok Thailand', 'Hanoi Vietnam', 'Palawan Philippines', 'Osaka Japan', 'Chiang Mai Thailand', 'Hoi An Vietnam', 'Cebu Philippines', 'Kyoto Japan', 'Krabi Thailand'];
    $gallery = [['gat-gallery-1', 'Kyoto, Japan'], ['gat-gallery-3', 'Wat Mahathat, Thailand'], ['gat-gallery-4', 'Mu Cang Chai, Vietnam'], ['gat-gallery-2', 'Oshino Hakkai, Japan']];
    $tileStem = fn ($d) => $media('gat-dest-'.$d->slug)?->path ?? $d->image;
@endphp

@if($hero)
    @push('head')
        <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif

@section('content')
{{-- 1. HERO: photo slideshow, headline, destination picker, city ticker --}}
<section class="relative isolate flex min-h-[38rem] flex-col justify-end overflow-hidden pt-32 text-white sm:min-h-[44rem] lg:min-h-[100svh]" aria-labelledby="hero-title"
         x-data="{ i: 0, n: {{ max(1, $heroSlides->count()) }} }" x-init="if (n > 1 && !matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => i = (i + 1) % n, 6000)">
    @foreach($heroSlides as $n => $slide)
        <div class="absolute inset-0 -z-20 transition-opacity duration-[1500ms]" @if($n) x-cloak @endif :class="i === {{ $n }} ? 'opacity-100' : 'opacity-0'" aria-hidden="{{ $n ? 'true' : 'false' }}">
            <x-picture :path="$slide->path" :alt="$n ? '' : null" :priority="$n === 0" hires sizes="100vw" class="h-full w-full object-cover"/>
        </div>
    @endforeach
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-pine-dark/75 via-brand-pine-dark/35 to-brand-pine-dark/10" aria-hidden="true"></div>
    <div class="container-x pb-10 lg:pb-16">
        <div class="max-w-xl mobile-center">
            <h1 id="hero-title" class="uppercase leading-[1.05] text-white text-[2.4rem] sm:text-5xl lg:text-[3.6rem]">{{ $page->text('hero_h1', \App\Http\Controllers\Admin\PageController::HOME_TEXT['hero_h1'][1]) }}</h1>
            <p class="mt-5 text-white/90 sm:text-lg">{{ $page->text('hero_sub', \App\Http\Controllers\Admin\PageController::HOME_TEXT['hero_sub'][1]) }}</p>
            <form action="{{ route('destinations.index') }}" method="get" class="mt-8 max-w-lg text-left"
                  @submit.prevent="location.href = $refs.dest.value">
                <label for="hero-dest" class="block text-sm">Enter Destination</label>
                <div class="mt-2 flex gap-3 max-sm:flex-col">
                    <select id="hero-dest" x-ref="dest" class="field-input flex-1 border-white !bg-transparent !text-white [&>option]:text-ink">
                        @foreach($destinations as $d)<option value="{{ route('destinations.show', $d->slug) }}">{{ $d->name }}</option>@endforeach
                    </select>
                    <button type="submit" class="btn btn-primary">Explore Now</button>
                </div>
            </form>
        </div>
        <div class="marquee mt-14 [mask-image:linear-gradient(to_right,transparent,#000_6%,#000_94%,transparent)]" aria-label="Places we travel">
            <div class="marquee-track gap-6 pr-6 font-display text-xl sm:text-2xl" style="animation-duration: 45s">
                @foreach([false, true] as $dup)
                    <p class="flex shrink-0 gap-6" @if($dup) aria-hidden="true" @endif>@foreach($cities as $c)<span>{{ $c }}</span>@endforeach</p>
                @endforeach
            </div>
        </div>
    </div>
</section>

@include('partials.gat.consult-strip')

{{-- 2. THE GOASIANTOURS DIFFERENCE --}}
@include('partials.gat.difference')

{{-- 3. UNLOCK THE ESSENCE OF ASIA: travel styles carousel --}}
<section class="gat-section-grey py-20 sm:py-24" aria-labelledby="essence-title">
    <div class="container-x grid gap-10 lg:grid-cols-[19rem_1fr] lg:items-center">
        <div class="mobile-center">
            <img src="{{ asset('images/site/ornament-keys.webp') }}" alt="" width="98" height="88" loading="lazy" class="h-auto w-12 max-lg:mx-auto">
            <h2 id="essence-title" class="mt-6 text-[2rem] leading-tight">Unlock the Essence of Asia</h2>
            <p class="mt-4 text-ink-soft">Embark on a journey through Asia’s diverse landscapes, from the bustling streets of Tokyo to the lush jungles of Vietnam. GoAsianTours curates unforgettable experiences where rich cultures, breathtaking scenery, and modern luxury come together for a truly extraordinary adventure.</p>
            <button type="button" class="btn btn-teal mt-7" @click="$store.modal.show()">Get Quote <x-icon name="arrow-right" class="size-4"/></button>
        </div>
        <div data-carousel="all" class="flex min-w-0 snap-x snap-mandatory gap-5 overflow-x-auto pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach($styles as $s)
                <article class="flex w-[85%] shrink-0 snap-start flex-col bg-white sm:w-[calc(50%-0.65rem)]">
                    <a href="{{ route('travel-styles.show', $s->slug) }}" class="block aspect-[6/5] overflow-hidden bg-brand-frost" tabindex="-1" aria-hidden="true">
                        @if($s->image)<x-picture :path="$s->image" alt="" sizes="(min-width: 640px) 24rem, 85vw" class="h-full w-full object-cover transition duration-700 hover:scale-105"/>@endif
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="font-display text-xl uppercase"><a href="{{ route('travel-styles.show', $s->slug) }}" class="hover:text-brand-copper">{{ $s->name }}</a></h3>
                        <p class="mt-3 text-sm text-ink-soft">{{ $s->summary }}</p>
                        <div class="mt-auto pt-5"><button type="button" class="btn btn-primary btn-sm" data-title="Enquire: {{ $s->name }}" data-prefill="I'm interested in {{ $s->name }}: " @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Enquire Now <x-icon name="arrow-right" class="size-3.5"/></button></div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. EXPLORE ASIA'S FINEST DESTINATIONS --}}
<section class="bg-white py-20 sm:py-24" aria-labelledby="dest-title">
    @include('partials.gat.title', ['id' => 'dest-title', 'lead' => 'Explore Asia’s', 'title' => 'Finest destinations in style'])
    <div data-carousel="all" class="mt-10 flex snap-x snap-mandatory gap-2 overflow-x-auto pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        @foreach($tiles as $d)
            <a href="{{ route('destinations.show', $d->slug) }}" class="gat-tile h-[22rem] w-[90%] shrink-0 snap-start bg-brand-pine sm:h-[30rem] md:w-[calc(50%-0.25rem)]">
                @if($p = $tileStem($d))<x-picture :path="$p" alt="" sizes="(min-width: 768px) 50vw, 90vw" class="h-full w-full object-cover"/>@endif
                <span class="absolute bottom-8 left-6 z-10">
                    <span class="block font-display text-2xl uppercase">{{ $d->name }}</span>
                    <span class="mt-3 inline-flex items-center gap-2 border border-white px-4 py-2 font-display text-sm uppercase">Explore <x-icon name="arrow-right" class="size-4"/></span>
                </span>
            </a>
        @endforeach
    </div>
    <p class="mt-6 text-center"><a href="{{ route('destinations.index') }}" class="btn btn-teal">View All <x-icon name="arrow-right" class="size-4"/></a></p>
</section>

{{-- 5. FEATURED PACKAGES --}}
@if($featured->isNotEmpty())
<section class="gat-section-grey py-20 sm:py-24" aria-labelledby="featured-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'featured-title', 'ornament' => 'diamond', 'lead' => 'Featured', 'title' => 'Packages'])
        <div data-carousel="md" class="-mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
            @foreach($featured as $p)
                <x-gat-package-card :package="$p" class="w-[85%] shrink-0 snap-start md:w-auto"/>
            @endforeach
        </div>
        <p class="mt-10 text-center"><a href="{{ route('packages.index') }}" class="btn btn-primary">More Packages <x-icon name="arrow-right" class="size-4"/></a></p>
    </div>
</section>
@endif

{{-- 6. EXCLUSIVE OFFERS --}}
@include('partials.gat.offer-band')

{{-- 7. THE GOASIANTOURS STANDARD --}}
@include('partials.gat.standard')

{{-- 8. TESTIMONIALS (only the reviews switched on in Admin > Testimonials) --}}
@include('partials.gat.testimonials', ['testimonials' => $testimonials])

{{-- 9. GALLERY --}}
<section class="gat-section-grey py-20 sm:py-24" aria-labelledby="gallery-title">
    <div class="container-x max-w-[60rem]">
        @include('partials.gat.title', ['id' => 'gallery-title', 'ornament' => 'camera', 'title' => 'Gallery'])
        @foreach([[0, 1, 'md:grid-cols-[1fr_2fr]'], [2, 3, 'md:grid-cols-[2fr_1fr]']] as [$x, $y, $cols])
            <div class="{{ $x ? 'mt-2' : 'mt-12' }} grid grid-cols-2 gap-2 {{ $cols }}">
                @foreach([$gallery[$x], $gallery[$y]] as [$stem, $label])
                    <figure class="gat-tile h-56 bg-brand-frost md:h-80">
                        @if($m = $media($stem))<x-picture :path="$m->path" sizes="(min-width: 768px) 40rem, 50vw" class="h-full w-full object-cover"/>@endif
                        <figcaption class="absolute bottom-4 left-4 z-10 font-display text-sm uppercase sm:text-base">{{ $label }}</figcaption>
                    </figure>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

{{-- 10. OUR STORY, YOUR JOURNEY --}}
<section class="bg-white py-20 sm:py-24" aria-labelledby="story-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-[1fr_6rem_1fr]">
        <div class="aspect-square overflow-hidden bg-brand-frost">@if($m = $media('gat-story'))<x-picture :path="$m->path" sizes="(min-width: 1024px) 40vw, 100vw" class="h-full w-full object-cover"/>@endif</div>
        <img src="{{ asset('images/site/ornament-key.png') }}" alt="" width="200" height="63" loading="lazy" class="mx-auto hidden w-16 rotate-90 lg:block">
        <div class="mobile-center">
            <h2 id="story-title" class="gat-h2"><span class="gat-lead !text-[1em]">Our Story,</span>Your Journey</h2>
            <p class="mt-5 text-ink-soft">At <strong class="text-ink">GoAsianTours</strong>, we specialize in crafting immersive journeys where <strong class="text-ink">luxury meets culture</strong>. We carefully curate each detail to ensure every trip is unique—offering exclusive experiences, seamless comfort, and authentic local encounters. Whether it's private access to cultural landmarks or luxurious accommodations, we promise an unforgettable adventure with a personal touch.</p>
            <a href="{{ route('destinations.index') }}" class="btn btn-primary mt-8">Explore Our Destinations <x-icon name="arrow-right" class="size-4"/></a>
        </div>
    </div>
</section>

{{-- 11. PARTNERS --}}
@include('partials.gat.partners')

{{-- 12. OUR ARTICLES --}}
@include('partials.gat.articles', ['posts' => $posts])

{{-- 13. REQUEST A QUOTE --}}
@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
