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
<section class="relative isolate overflow-hidden bg-white py-20 lg:pb-48 lg:pt-[9.4rem]" aria-labelledby="standard-title">
    <img src="{{ asset('images/site/world-map.webp') }}" alt="" width="1508" height="800" loading="lazy" class="pointer-events-none absolute left-1/2 top-[60%] -z-10 w-[min(100rem,140%)] max-w-none -translate-x-1/2 -translate-y-1/2 opacity-60">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'standard-title', 'ornament' => 'crown', 'size' => 'xl', 'lead' => 'Experience the', 'title' => 'GoAsianTours Standard'])
        <ul data-carousel="md" class="-mx-4 flex snap-x snap-mandatory overflow-x-auto px-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:overflow-visible md:px-0 mt-14 text-center md:grid md:grid-cols-2 md:gap-x-6 md:gap-y-12 lg:mt-[6.5rem] lg:grid-cols-4 lg:gap-y-16">
            @foreach($items as $n => [$t, $d])
                <li class="w-1/2 shrink-0 snap-start px-2 md:w-auto md:px-0 {{ $n === 4 ? 'lg:col-start-2' : '' }}">
                    <img src="{{ asset('images/site/icons/standard-'.($n + 1).'.png') }}" alt="" width="120" height="65" loading="lazy" class="mx-auto h-[4.0625rem] w-auto">
                    <h3 class="mx-auto mt-5 max-w-[16.5rem] font-display text-xl uppercase leading-tight text-brand-pine-dark">{{ $t }}</h3>
                    <p class="mx-auto mt-2 max-w-[16.5rem] text-lg leading-[1.2] text-brand-pine-dark">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
