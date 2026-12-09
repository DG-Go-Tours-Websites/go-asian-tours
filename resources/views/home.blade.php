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
{{-- 1. HERO: photo slideshow, headline, destination picker, city ticker (91% of the window and at least 820px tall on desktop, as on the source; taller windows push the content down) --}}
<section class="relative isolate flex min-h-[38rem] flex-col overflow-hidden pt-32 text-white sm:min-h-[44rem] lg:h-[max(51.25rem,91vh)] lg:min-h-0 lg:pt-[calc(12.4rem_+_max(0px,_91vh_-_51.25rem))]" aria-labelledby="hero-title"
         x-data="{ i: 0, n: {{ max(1, $heroSlides->count()) }} }" x-init="if (n > 1 && !matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => i = (i + 1) % n, 6000)">
    @foreach($heroSlides as $n => $slide)
        <div class="absolute inset-0 -z-20 transition-opacity duration-[1500ms]" @if($n) x-cloak @endif :class="i === {{ $n }} ? 'opacity-100' : 'opacity-0'" aria-hidden="{{ $n ? 'true' : 'false' }}">
            <x-picture :path="$slide->path" :alt="$n ? '' : null" :priority="$n === 0" hires sizes="100vw" class="h-full w-full object-cover"/>
        </div>
    @endforeach
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-pine-dark/70 via-brand-pine-dark/30 to-brand-pine-dark/5" aria-hidden="true"></div>
    <div class="container-x pb-10 lg:pb-0">
        <div class="mobile-center">
            <h1 id="hero-title" class="uppercase leading-[1.3] text-white text-[2.4rem] sm:text-5xl lg:text-[3.375rem]">{{ $page->text('hero_h1', \App\Http\Controllers\Admin\PageController::HOME_TEXT['hero_h1'][1]) }}</h1>
            <p class="mt-5 max-w-[39rem] text-lg leading-normal max-lg:mx-auto">{{ $page->text('hero_sub', \App\Http\Controllers\Admin\PageController::HOME_TEXT['hero_sub'][1]) }}</p>
            <form action="{{ route('destinations.index') }}" method="get" class="mt-10 max-w-[37.5rem] text-left max-lg:mx-auto lg:mt-[5.9rem]"
                  @submit.prevent="location.href = $refs.dest.value">
                <label for="hero-dest" class="block leading-none">Enter Destination</label>
                <div class="mt-3 flex gap-2.5 max-sm:flex-col">
                    <select id="hero-dest" x-ref="dest" class="field-input min-h-[3.25rem] flex-1 rounded-none border-2 border-white !bg-transparent p-3 font-display text-xl font-light !text-white [&>option]:text-ink">
                        @foreach($destinations as $d)<option value="{{ route('destinations.show', $d->slug) }}">{{ $d->name }}</option>@endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm min-w-[10.8rem] px-[1.875rem] text-xl normal-case">Explore Now</button>
                </div>
            </form>
        </div>
        <div class="marquee mt-14 [mask-image:linear-gradient(to_right,transparent,#000_4%,#000_96%,transparent)] lg:mt-24" aria-label="Places we travel">
            <div class="marquee-track gap-6 pr-6 font-display text-xl font-light" style="animation-duration: 45s">
                @foreach([false, true] as $dup)
                    <p class="flex shrink-0 gap-6" @if($dup) aria-hidden="true" @endif>@foreach($cities as $c)<span>{{ $c }}</span>@endforeach</p>
                @endforeach
            </div>
        </div>
    </div>
</section>


{{-- 2. THE GOASIANTOURS DIFFERENCE --}}
@include('partials.gat.difference')

{{-- 3. UNLOCK THE ESSENCE OF ASIA: travel styles carousel (two cards visible, arrows top right, bars under the cards) --}}
<section class="gat-section-grey py-20 lg:pb-20 lg:pt-[5.6rem]" aria-labelledby="essence-title">
    <div class="container-x grid gap-10 lg:grid-cols-[23.75rem_1fr] lg:items-center lg:gap-[5.6rem]">
        <div class="mobile-center">
            <img src="{{ asset('images/site/ornament-keys.webp') }}" alt="" width="98" height="88" loading="lazy" class="h-auto w-[50px] max-lg:mx-auto">
            <h2 id="essence-title" class="mt-8 text-[2rem] leading-tight">Unlock the Essence of Asia</h2>
            <p class="mt-5 text-lg leading-[1.2] lg:text-xl">Embark on a journey through Asia’s diverse landscapes, from the bustling streets of Tokyo to the lush jungles of Vietnam. GoAsianTours curates unforgettable experiences where rich cultures, breathtaking scenery, and modern luxury come together for a truly extraordinary adventure.</p>
            <button type="button" class="btn btn-teal mt-8" @click="$store.modal.show()">Get Quote <x-icon name="arrow-right" class="size-4"/></button>
        </div>
        <div class="min-w-0">
            <div id="essence-arrows" class="mb-4 justify-end max-lg:hidden"></div>
            <div data-carousel="all" data-carousel-arrows="#essence-arrows" class="flex snap-x snap-mandatory gap-[1.875rem] overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach($styles as $s)
                    <article class="flex w-[85%] shrink-0 snap-start flex-col bg-white sm:w-[calc(50%-0.94rem)]">
                        <a href="{{ route('travel-styles.show', $s->slug) }}" class="block h-64 overflow-hidden bg-brand-frost sm:h-[25rem]" tabindex="-1" aria-hidden="true">
                            @if($s->image)<x-picture :path="$s->image" alt="" sizes="(min-width: 640px) 26rem, 85vw" class="h-full w-full object-cover transition duration-700 hover:scale-105"/>@endif
                        </a>
                        <div class="flex flex-1 flex-col px-5 pb-8 pt-6">
                            <h3 class="font-display text-2xl font-light uppercase leading-tight text-[#020a1f]"><a href="{{ route('travel-styles.show', $s->slug) }}" class="hover:text-brand-copper">{{ $s->name }}</a></h3>
                            <p class="mt-4 text-[1.0625rem] font-light leading-[1.2]">{{ $s->summary }}</p>
                            <div class="mt-auto pt-8"><button type="button" class="btn btn-primary btn-sm min-w-[13rem]" data-title="Enquire: {{ $s->name }}" data-prefill="I'm interested in {{ $s->name }}: " @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Enquire Now <x-icon name="arrow-right" class="size-4"/></button></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 4. EXPLORE ASIA'S FINEST DESTINATIONS (full width, two tiles visible) --}}
<section class="bg-white py-20 lg:pb-20 lg:pt-[3.75rem]" aria-labelledby="dest-title">
    <div class="container-x text-center">
        <h2 id="dest-title" class="gat-h2 !text-[1.75rem] sm:!text-[2rem]"><span class="gat-lead !text-[1em]">Explore Asia’s</span>Finest destinations in style</h2>
    </div>
    <div class="container-x mt-6 lg:mt-1"><div id="dest-arrows" class="justify-end"></div></div>
    <div data-carousel="all" data-carousel-arrows="#dest-arrows" class="mt-3 lg:mt-1 flex snap-x snap-mandatory gap-2.5 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        @foreach($tiles as $d)
            <a href="{{ route('destinations.show', $d->slug) }}" class="gat-tile h-[26rem] w-[90%] shrink-0 snap-start bg-brand-pine sm:h-[37.5rem] md:w-[calc(50%-0.32rem)]">
                @if($p = $tileStem($d))<x-picture :path="$p" alt="" sizes="(min-width: 768px) 50vw, 90vw" class="h-full w-full object-cover"/>@endif
                <span class="absolute bottom-10 left-[1.875rem] z-10">
                    <span class="block font-display text-[1.75rem] font-light uppercase leading-tight">{{ $d->name }}</span>
                    <span class="mt-4 inline-flex min-h-[3.25rem] items-center gap-2 border border-white px-7 font-display text-lg font-light uppercase">Explore <x-icon name="arrow-right" class="size-4"/></span>
                </span>
            </a>
        @endforeach
    </div>
    <p class="mt-8 text-center"><a href="{{ route('destinations.index') }}" class="btn btn-teal min-w-[13.4rem] text-2xl">View All <x-icon name="arrow-right" class="size-5"/></a></p>
</section>

{{-- 5. FEATURED PACKAGES --}}
@if($featured->isNotEmpty())
<section class="gat-section-grey py-20 lg:pb-24 lg:pt-[5.6rem]" aria-labelledby="featured-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'featured-title', 'ornament' => 'diamond', 'size' => 'xl', 'lead' => 'Featured', 'title' => 'Packages'])
        <div data-carousel="md" class="-mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:gap-[1.875rem] md:overflow-visible md:px-0 lg:mt-[5.6rem]">
            @foreach($featured as $p)
                <x-gat-package-card :package="$p" class="w-[85%] shrink-0 snap-start md:w-auto"/>
            @endforeach
        </div>
        <p class="mt-12 text-center"><a href="{{ route('packages.index') }}" class="btn btn-primary min-w-[19.75rem] text-[1.5625rem]">More Packages <x-icon name="arrow-right" class="size-5"/></a></p>
    </div>
</section>
@endif

{{-- 6. EXCLUSIVE OFFERS --}}
@include('partials.gat.offer-band')

{{-- 7. THE GOASIANTOURS STANDARD --}}
@include('partials.gat.standard')

{{-- 8. TESTIMONIALS (only the reviews switched on in Admin > Testimonials) --}}
@include('partials.gat.testimonials', ['testimonials' => $testimonials])

{{-- 9. GALLERY: full width, two 700px rows (1/3 + 2/3, then 2/3 + 1/3) --}}
<section class="gat-section-grey py-20 lg:pb-[5.6rem] lg:pt-10" aria-labelledby="gallery-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'gallery-title', 'ornament' => 'camera', 'title' => 'Gallery', 'titleClass' => '!text-brand-pine-dark'])
        @foreach([[0, 1, 'md:grid-cols-[1fr_2fr]'], [2, 3, 'md:grid-cols-[2fr_1fr]']] as [$x, $y, $cols])
            <div class="{{ $x ? 'mt-2.5' : 'mt-12 lg:mt-[8.6rem]' }} grid grid-cols-2 gap-2.5 {{ $cols }}">
                @foreach([$gallery[$x], $gallery[$y]] as [$stem, $label])
                    <figure class="gat-tile h-64 bg-brand-frost md:h-[28rem] lg:h-[43.75rem]">
                        @if($m = $media($stem))<x-picture :path="$m->path" sizes="(min-width: 768px) 60vw, 50vw" class="h-full w-full object-cover"/>@endif
                        <figcaption class="absolute bottom-6 left-5 z-10 font-display text-base uppercase leading-none sm:bottom-8 sm:text-2xl">{{ $label }}</figcaption>
                    </figure>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

{{-- 10. OUR STORY, YOUR JOURNEY --}}
<section class="bg-white py-20 lg:py-[5.6rem]" aria-labelledby="story-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-[37.5rem_1fr_28.75rem]">
        <div class="aspect-square overflow-hidden bg-brand-frost">@if($m = $media('gat-story'))<x-picture :path="$m->path" sizes="(min-width: 1024px) 600px, 100vw" class="h-full w-full object-cover"/>@endif</div>
        <img src="{{ asset('images/site/ornament-key.svg') }}" alt="" width="54" height="254" loading="lazy" class="mx-auto hidden h-[15.9rem] w-auto lg:block">
        <div class="mobile-center">
            <h2 id="story-title" class="gat-h2 !text-[1.875rem] lg:!text-[2.5rem]"><span class="block">Our Story,</span>Your Journey</h2>
            <p class="mt-5 text-lg leading-[1.3]">At <strong>GoAsianTours</strong>, we specialize in crafting immersive journeys where <strong>luxury meets culture</strong>. We carefully curate each detail to ensure every trip is unique—offering exclusive experiences, seamless comfort, and authentic local encounters. Whether it's private access to cultural landmarks or luxurious accommodations, we promise an unforgettable adventure with a personal touch.</p>
            <a href="{{ route('destinations.index') }}" class="btn btn-primary mt-8 min-h-[4.375rem] w-full max-w-[22.6rem] justify-between gap-6 px-10 text-left">Explore Our Destinations <x-icon name="arrow-right" class="size-5 shrink-0"/></a>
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
