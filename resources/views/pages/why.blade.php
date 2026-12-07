{{-- Why Us, copied from goasiantours.com/why-us/ (2026-12-07): intro (Admin > Pages > Why Us), "A seamless 5-step process",
     "Luxury redefined. Asia rediscovered.", "Our seamless process" cards, partners. Step copy is as written on the source. --}}
@extends('layouts.inner', ['heroImage' => \App\Models\Media::byStem('gat-why-thumb')?->path, 'wide' => true])

@php
    $steps = ['Explore & Get Inspired', 'Customize Your Dream Trip', 'Confirm & Secure Your Booking', 'Receive Your Luxury Travel Pack', 'Travel in Style & Comfort'];
    $cards = [
        ['Explore and Get Inspired', 'Browse our curated collection of luxury tour packages across Asia—from serene island escapes to vibrant cultural expeditions. Each tour page is filled with detailed itineraries, highlights, and inclusions to spark your wanderlust.'],
        ['Customize Your Trip', 'Found a tour you love? Let’s make it yours. Submit a Customize Quote Request directly from the package page or contact our travel experts to personalize your itinerary, upgrade accommodations, adjust travel dates, or add exclusive experiences.'],
        ['Expert Local Guides', 'Our certified, multilingual guides are more than just tour leaders—they’re passionate storytellers and cultural ambassadors who bring each destination to life. You’ll get the kind of insight and access only a true local can offer, delivered with warmth, professionalism, and discretion.'],
        ['Seamless Journey', 'From airport pick-up to check-out, we take care of everything. Private transfers, priority check-ins, restaurant reservations, activity scheduling—it’s all handled. And if anything changes during your journey, our 24/7 concierge team is just a call or message away.'],
        ['Exclusive Experiences: VIP Access', 'Enjoy behind-the-scenes access to temples, palaces, private villas, and world-class events. Dine with master chefs, meditate with monks, or cruise untouched lagoons—our curated experiences offer rare opportunities that go far beyond ordinary tourism.'],
    ];
@endphp

@section('main')
    <div class="gat-prose mx-auto max-w-3xl text-center">{!! $content !!}</div>
@endsection

@section('after')
<section class="gat-section-grey py-20 sm:py-24" aria-labelledby="how-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'how-title', 'ornament' => 'diamond', 'lead' => 'How it works', 'title' => 'A seamless 5-step process'])
        <ol class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
            @foreach($steps as $s)
                <li class="bg-white p-6 text-center">
                    <span class="mx-auto grid size-12 place-items-center rounded-full bg-brand-copper font-display text-lg text-white">{{ $loop->iteration }}</span>
                    <h3 class="mt-4 font-display text-base uppercase">{{ $s }}</h3>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section class="bg-white py-20 sm:py-24" aria-labelledby="redef-title">
    <div class="container-x max-w-3xl">
        @include('partials.gat.title', ['id' => 'redef-title', 'ornament' => 'flourish', 'lead' => 'Luxury redefined.', 'title' => 'Asia rediscovered.',
            'intro' => 'At Go Asian Tours, we believe that travel is not just about places—it’s about deep experiences, rich stories, and personal transformation. With a passion for excellence and an eye for detail, we specialize in bespoke luxury tours that blend authentic local insights with world-class hospitality.'])
    </div>
</section>

<section class="bg-brand-pine py-20 text-white sm:py-24" aria-labelledby="process-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'process-title', 'dark' => true, 'lead' => 'Why travelers like', 'title' => 'Our seamless process',
            'intro' => 'Planning your luxury journey should be just as enjoyable as the trip itself. That’s why we’ve designed a simple, stress-free 5-step process to guide you from inspiration to unforgettable experiences.'])
        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($cards as [$t, $body])
                <article class="flex flex-col border border-white/20 p-7">
                    <h3 class="font-display text-lg uppercase text-brand-clay">{{ $t }}</h3>
                    <p class="mt-3 flex-1 text-sm text-white/85">{{ $body }}</p>
                    <p class="mt-6"><button type="button" class="btn btn-outline-light btn-sm" @click="$store.modal.show()">Request a quote</button></p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@include('partials.gat.partners')
@endsection
