{{-- "Experience the GoAsianTours Standard": six drawn icons over a pale world map, as on goasiantours.com (home and About) --}}
@php
    $items = [
        ['Bespoke Itineraries', 'Your trip is uniquely designed to reflect your desires—every detail is crafted for your personal journey.'],
        ['Luxurious Stays', 'From secluded island retreats to five-star urban oases, experience comfort that’s second to none.'],
        ['VIP Access', 'Delve deeper into Asia with access to exclusive sites, private events, and behind-the-scenes experiences.'],
        ['Curated Expert Guidance', 'Our passionate, multilingual guides bring the culture, history, and beauty of each destination to life.'],
        ['Seamless Travel, Always', 'We manage all the details, from seamless transfers to personalized recommendations, so you travel stress-free.'],
        ['Sustainably Minded', 'We partner with eco-conscious resorts and local artisans, ensuring your travel benefits the people and places you visit.'],
    ];
@endphp
<section class="relative isolate overflow-hidden bg-white py-20 sm:py-24" aria-labelledby="standard-title">
    <img src="{{ asset('images/site/world-map.webp') }}" alt="" width="1508" height="800" loading="lazy" class="pointer-events-none absolute left-1/2 top-[55%] -z-10 w-[min(100rem,140%)] max-w-none -translate-x-1/2 -translate-y-1/2 opacity-60">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'standard-title', 'ornament' => 'crown', 'lead' => 'Experience the', 'title' => 'GoAsianTours Standard'])
        <ul class="mx-auto mt-14 grid max-w-6xl grid-cols-1 gap-x-8 gap-y-12 text-center sm:grid-cols-2 lg:grid-cols-4">
            @foreach($items as $n => [$t, $d])
                <li class="{{ $n === 4 ? 'lg:col-start-2' : '' }}">
                    <img src="{{ asset('images/site/icons/standard-'.($n + 1).'.png') }}" alt="" width="120" height="65" loading="lazy" class="mx-auto h-14 w-auto">
                    <h3 class="mt-4 font-display text-lg uppercase tracking-wide text-brand-copper">{{ $t }}</h3>
                    <p class="mx-auto mt-2 max-w-[16rem] text-sm text-ink-soft">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
