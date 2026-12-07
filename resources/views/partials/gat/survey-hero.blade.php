{{-- Photo hero with the survey, as on the goasiantours.com country pages: centred uppercase headline, the intro text, a copper
     "Complete the survey" box and the white survey card. Used by the country, package list, region and travel style pages.
     Vars: $image (media path), $title (the page h1), $text (plain text, optional), $h1 (bool, default true).
     The source's trust badges (10,000+ travelers, since 2010) are not shown until confirmed; the Google rating shows only when
     switched on with the real rating in Admin > Site settings. --}}
@php
    $heroMedia = \App\Models\Media::forPath($image ?? null) ?? \App\Models\Media::byStem('gat-hero-1');
    $tag = ($h1 ?? true) ? 'h1' : 'h2';
@endphp
@if($heroMedia)
    @push('head')
        <link rel="preload" as="image" href="{{ $heroMedia->url(1280) }}" imagesrcset="{{ $heroMedia->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
{{-- Phones: content starts right under the header, the long text is hidden and the title is smaller, so the survey shows without scrolling --}}
<section class="relative isolate overflow-hidden pb-10 pt-[5.25rem] text-center text-white sm:pb-14 sm:pt-32 lg:pt-36" aria-labelledby="hero-title">
    @if($heroMedia)<x-picture :path="$heroMedia->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-pine-dark/55" aria-hidden="true"></div>
    <div class="container-x max-w-4xl">
        <{{ $tag }} id="hero-title" class="uppercase text-white text-[1.9rem] leading-tight sm:text-5xl">{{ $title }}</{{ $tag }}>
        @if(! empty($text))<p class="mx-auto mt-4 hidden max-w-3xl text-[0.95rem] leading-relaxed text-white/95 sm:block">{{ $text }}</p>@endif
        <p class="mx-auto mt-4 max-w-md bg-brand-copper px-5 py-3 font-bold uppercase leading-snug tracking-wide sm:mt-7 sm:text-[0.95rem]">Complete the survey below for exclusive access to our top package deals</p>
        <div class="mx-auto mt-5 max-w-xl text-left"><x-hero-survey/></div>
        <x-google-rating class="mt-6"/>
    </div>
</section>
