{{-- About Us, laid out as goasiantours.com/about-us/ (2026-12-07): 600px photo hero, "What you will get" (four drawn icons),
     a grey block with "Bespoke Journeys Across Asia" and "Our Story" beside two overlapping photos, a grey "What Sets Us Apart"
     block with the "Our Commitment to You" tick list beside a tall photo, then the GoAsianTours Standard, partners, reviews,
     the newsletter band and "Request a quote".
     The words come from Admin > Pages > About, cut at each <h2> (PageController::blocks): 1st h2 = the grey intro,
     2nd = Our Story, 3rd = What Sets Us Apart (its h3 + list become the tick list); any further h2 is shown after them. --}}
@extends('layouts.app')

@php
    $blocks = \App\Http\Controllers\PageController::blocks($content);
    [$bIntro, $bStory, $bApart] = array_pad(array_slice($blocks, 0, 3), 3, null);
    $bMore = array_slice($blocks, 3);
    $photo = fn ($stem) => \App\Models\Media::byStem($stem);
@endphp

@section('content')
    @include('partials.gat.page-hero', ['image' => $photo('gat-about-hero') ?? $photo('gat-about-thumb'), 'title' => $page->title])

    @include('partials.gat.what-you-get')

    @if($bIntro || $bStory)
        <section class="gat-section-grey py-16 lg:pb-9 lg:pt-[5.6rem]" aria-labelledby="intro-title">
            <div class="container-x">
                @if($bIntro)
                    <h2 id="intro-title" class="text-center font-display text-[1.75rem] font-medium uppercase leading-tight text-brand-pine-dark sm:text-[2.5rem] sm:leading-none">{{ $bIntro['title'] }}</h2>
                    <div class="mx-auto mt-5 max-w-[57.2rem] text-center text-lg leading-[1.25] lg:text-xl [&_p+p]:mt-4">{!! $bIntro['html'] !!}</div>
                @endif
                @if($bStory)
                    <div class="mt-12 grid items-center gap-12 lg:mt-[2.2rem] lg:grid-cols-[48.25rem_1fr] lg:gap-[1.5rem]">
                        <div class="relative mx-auto w-full max-w-[48.25rem] pb-[24%] lg:h-[52.125rem] lg:pb-0">
                            @if($a = $photo('gat-about-story-1'))<x-picture :path="$a->path" :alt="$a->alt ?? ''" sizes="(min-width: 1024px) 38rem, 75vw" class="block h-auto w-[79%] lg:h-[34.75rem] lg:w-[38.125rem] lg:object-cover"/>@endif
                            @if($b = $photo('gat-about-story-2'))<x-picture :path="$b->path" :alt="$b->alt ?? ''" sizes="(min-width: 1024px) 37rem, 75vw" class="absolute bottom-0 right-0 block h-auto w-[77%] lg:left-[7.625rem] lg:right-auto lg:h-[31.5625rem] lg:w-[37rem] lg:object-cover"/>@endif
                        </div>
                        <div class="mobile-center lg:pb-6">
                            <img src="{{ asset('images/site/ornament-scroll.svg') }}" alt="" width="153" height="88" class="h-auto w-[7.5rem] max-lg:mx-auto" loading="lazy">
                            <h3 class="mt-2 font-display text-[1.75rem] font-medium uppercase leading-tight text-brand-pine-dark lg:text-[2.125rem]">{{ $bStory['title'] }}</h3>
                            <div class="mt-4 max-w-[30.4rem] text-lg leading-normal lg:text-[1.375rem] [&_p+p]:mt-4 max-lg:mx-auto">{!! $bStory['html'] !!}</div>
                            <a href="{{ route('destinations.index') }}" class="mt-12 inline-flex min-h-[4.125rem] min-w-[12.5rem] items-center justify-center gap-6 border border-[#5b5b5b] px-[1.875rem] font-display text-[0.9375rem] font-light uppercase leading-tight text-[#5b5b5b] transition hover:border-brand-copper hover:text-brand-copper-dark">
                                <span class="max-w-[7rem] text-center">View Locations</span><x-icon name="arrow-right" class="size-4 shrink-0"/></a>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if($bApart)
        <section class="gat-section-grey pb-16 pt-12 lg:pb-[3.8rem] lg:pt-[7.4rem]" aria-labelledby="apart-title">
            <div class="container-x grid items-start gap-12 lg:grid-cols-[1fr_41.25rem] lg:gap-0">
                <div class="mobile-center lg:pl-[3.75rem] lg:pr-10">
                    <h2 id="apart-title" class="font-display text-[1.75rem] font-normal uppercase leading-none text-brand-pine-dark lg:text-[2.125rem]">{{ $bApart['title'] }}</h2>
                    <div class="gat-ticks mt-5 max-w-[31.9rem] text-lg leading-[1.25] lg:text-[1.375rem] [&>p+p]:mt-4 max-lg:mx-auto max-lg:text-left">{!! $bApart['html'] !!}</div>
                </div>
                @if($c = $photo('gat-about-apart'))
                    <x-picture :path="$c->path" :alt="$c->alt ?? ''" sizes="(min-width: 1024px) 41rem, 100vw" class="h-[28rem] w-full object-cover sm:h-[36rem] lg:h-[43.75rem]"/>
                @endif
            </div>
        </section>
    @endif

    @foreach($bMore as $m)
        <section class="bg-white py-16" aria-labelledby="more-{{ $loop->index }}">
            <div class="container-x max-w-3xl">
                <h2 id="more-{{ $loop->index }}" class="font-display text-[1.75rem] font-medium uppercase text-brand-pine-dark">{{ $m['title'] }}</h2>
                <div class="gat-prose mt-5">{!! $m['html'] !!}</div>
            </div>
        </section>
    @endforeach

    @include('partials.gat.standard')
    @include('partials.gat.partners')
    @include('partials.gat.testimonials', ['testimonials' => $testimonials])
    @include('partials.gat.newsletter', ['newsletterPhoto' => 'gat-band-falls'])
    @include('partials.gat.request-quote')
@endsection
@section('flush_footer', '1')
@section('dark_header', '1')
