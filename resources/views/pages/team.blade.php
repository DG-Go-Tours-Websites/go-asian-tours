{{-- Meet The Team, laid out as goasiantours.com/meet-the-team/ (2026-12-07): the About photo hero with "Meet The Team", then
     grey cards (photo, first name, the short teaser with the brand in bold, the company Facebook link, "See More" opening the
     profile pop-up), the newsletter band and "Request a quote". People: Admin > Team (bio = the card teaser, profile = the
     pop-up text); an intro in Admin > Pages > Meet Our Team shows above the cards when filled in. --}}
@extends('layouts.app')

@php
    $hero = \App\Models\Media::byStem('gat-about-hero') ?? \App\Models\Media::byStem('gat-about-thumb');
    $fb = $site['facebook_url'] ?? '';
    // the source sets the brand name in bold inside each teaser
    $teaser = fn ($text) => preg_replace('/\b(GoAsianTours|Go Asian Tours,?)/', '<strong class="font-bold">$1</strong>', e($text));
@endphp

@section('content')
    @include('partials.gat.page-hero', ['image' => $hero, 'title' => 'Meet The Team', 'size' => 75])

    <section class="bg-white pb-16 pt-14 lg:pb-[4.2rem] lg:pt-[6.25rem]" aria-label="Our travel consultants">
        <div class="container-x">
            @if(trim(strip_tags($content)) !== '' && ! str_contains($content, '[PLACEHOLDER'))<div class="gat-prose mx-auto mb-12 max-w-3xl text-center">{!! $content !!}</div>@endif
            @if($members->isNotEmpty())
                <div x-data="{ open: null }" @keydown.escape.window="open = null" x-effect="document.body.classList.toggle('overflow-hidden', open !== null)">
                    <ul class="mx-auto grid max-w-[24rem] gap-10 sm:max-w-none sm:grid-cols-2 lg:grid-cols-4 lg:px-2.5">
                        @foreach($members as $m)
                            <li class="flex flex-col bg-brand-mist shadow-[0_14px_14px_-10px_rgb(0_0_0/0.12)]">
                                <div class="h-[17rem] overflow-hidden bg-brand-frost sm:h-[14.75rem]">
                                    @if($m->image)<x-picture :path="$m->image" sizes="(min-width: 1024px) 18.5rem, (min-width: 640px) 45vw, 92vw" class="h-full w-full object-cover object-top"/>
                                    @else<span class="grid h-full w-full place-items-center text-brand-pine/60" aria-hidden="true"><x-icon name="users" class="h-20 w-20"/></span>@endif
                                </div>
                                <div class="flex flex-1 flex-col px-3.5 pb-3.5 pt-5">
                                    <h2 class="font-display text-[1.375rem] font-medium uppercase leading-normal text-brand-pine-dark">{{ \Illuminate\Support\Str::before($m->name, ' ') }}</h2>
                                    @if($m->role)<p class="sr-only">{{ $m->role }}</p>@endif
                                    @if($m->bio)<p class="mt-4 text-[1.0625rem] leading-normal text-[#666]">{!! $teaser($m->bio) !!}</p>@endif
                                    <div class="mt-auto flex items-center justify-between pt-8">
                                        @if($fb)<a href="{{ $fb }}" target="_blank" rel="noopener" class="grid size-10 place-items-center text-brand-copper-dark hover:text-brand-copper" aria-label="Go Asian Tours on Facebook (opens in a new tab)"><x-icon name="facebook" class="size-5"/></a>@else<span></span>@endif
                                        <button type="button" class="inline-flex min-h-[3.375rem] items-center bg-brand-copper-dark px-[1.875rem] text-base font-medium text-white transition hover:bg-brand-pine" @click="open = {{ $m->id }}" aria-haspopup="dialog">See More <span class="sr-only">about {{ $m->name }}</span></button>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>

            @foreach($members as $m)
                @php
                    // The popup text copied from the source starts with the full name as a heading (and an empty photo figure):
                    // use that name as the popup title and drop both from the text.
                    $profile = (string) $m->profile;
                    $fullName = preg_match('#<h2[^>]*>(.*?)</h2>#s', $profile, $nm) ? trim(strip_tags($nm[1])) : $m->name;
                    $profile = trim(preg_replace(['#<h2[^>]*>.*?</h2>#s', '#<figure>\s*</figure>#'], '', $profile, 1));
                @endphp
                <div x-show="open === {{ $m->id }}" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-brand-pine-dark/80 p-4 backdrop-blur-sm" @click.self="open = null"
                     role="dialog" aria-modal="true" aria-labelledby="member-{{ $m->id }}-name">
                    <div class="relative grid max-h-[90vh] w-full max-w-3xl overflow-y-auto bg-white shadow-2xl sm:grid-cols-[0.8fr_1.2fr]" @click.stop>
                        <button type="button" class="absolute right-3 top-3 z-10 grid size-10 place-items-center rounded-full bg-white/90 text-brand-pine shadow hover:bg-brand-gold" @click="open = null" aria-label="Close profile"><x-icon name="x" class="h-5 w-5"/></button>
                        <div class="relative min-h-56 bg-brand-frost sm:min-h-full">@if($m->image)<x-picture :path="$m->image" sizes="(min-width: 640px) 20rem, 92vw" class="absolute inset-0 h-full w-full object-cover object-top"/>@endif</div>
                        <div class="p-6 sm:p-8">
                            <h3 id="member-{{ $m->id }}-name" class="text-2xl font-bold text-brand-pine sm:text-3xl">{{ $fullName }}</h3>
                            @if($m->role)<p class="mt-1 text-xs font-bold uppercase tracking-[0.16em] text-ink-soft">{{ $m->role }}</p>@endif
                            <div class="gat-prose mt-5 text-[0.95rem]">
                                @if($profile !== '' && str_contains($profile, '<')){!! \App\Support\Html::clean($profile) !!}
                                @else @foreach(preg_split('/\R{2,}/', trim(($profile ?: (string) $m->bio))) as $para)@if($para !== '')<p>{{ $para }}</p>@endif @endforeach @endif
                            </div>
                            <button type="button" class="btn btn-primary mt-7" data-title="Ask {{ $m->name }}" data-prefill="I would like to speak to {{ $m->name }}."
                                    @click="open = null; $store.modal.show({form:'package_question', ...$el.dataset})">Ask {{ \Illuminate\Support\Str::before($m->name, ' ') }} a question</button>
                        </div>
                    </div>
                </div>
            @endforeach
                </div>
            @endif
        </div>
    </section>

    @include('partials.gat.newsletter', ['newsletterPhoto' => 'gat-band-falls'])
    @include('partials.gat.request-quote')
@endsection
@section('flush_footer', '1')
@section('dark_header', '1')
