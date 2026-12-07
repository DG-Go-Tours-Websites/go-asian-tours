{{-- Photo hero with the survey, as on the goasiantours.com country pages: centred uppercase headline, the intro text, a copper
     "Complete the survey" box and the white survey card. Used by the country, package list, region and travel style pages.
     Vars: $image (media path), $title (the page h1), $text (plain text, optional), $h1 (bool, default true).
     Full window height on desktops, with the source's three trust badges under the survey (10,000+ travelers, 4.9/5 on Google,
     since 2010: copied as the source shows them, listed in CONTENT_TO_CONFIRM.md). --}}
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
<section class="relative isolate overflow-hidden pb-10 pt-[5.25rem] text-center text-white sm:pb-14 sm:pt-32 lg:flex lg:min-h-[56.25rem] lg:flex-col lg:pb-24 lg:pt-[9.6rem]" aria-labelledby="hero-title">
    @if($heroMedia)<x-picture :path="$heroMedia->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-pine-dark/55" aria-hidden="true"></div>
    <div class="container-x">
        <{{ $tag }} id="hero-title" class="uppercase text-white text-[1.9rem] font-light leading-tight sm:text-5xl lg:text-[3.4375rem]">{{ $title }}</{{ $tag }}>
        @if(! empty($text))<p class="mx-auto mt-2 hidden max-w-[59rem] text-lg leading-normal sm:block">{{ $text }}</p>@endif
        <p class="mx-auto mt-4 max-w-[36rem] bg-brand-copper px-5 py-3 font-bold uppercase leading-snug tracking-[0.025em] sm:mt-8 sm:text-lg">Complete the survey below for exclusive access to our top package deals</p>
        <div class="mx-auto mt-5 max-w-[42.5rem] text-left"><x-hero-survey/></div>
        @include('partials.gat.trust-badges', ['class' => 'mx-auto mt-8 max-w-[22rem] justify-center sm:max-w-none lg:mt-auto lg:pt-6'])
    </div>
</section>
