{{-- "The GoAsianTours Difference": four drawn icons, as on goasiantours.com (home) --}}
@php
    $items = [
        [3, 'Exclusive Access', 'Enjoy skip-the-line entry, private visits, and exclusive events you won’t find on typical tours.'],
        [1, 'Verified Local Partners', 'Travel with trusted providers who meet top standards for safety, quality, and insider access.'],
        [4, 'Expert Local Guides', 'Multilingual, culturally savvy guides who deliver rich stories and real connections.'],
        [2, 'Luxury Touches', 'Benefit from curated upgrades, spa retreats, and personalized touches made for you.'],
    ];
@endphp
<section class="bg-white pb-20 pt-14 sm:pt-[3.75rem]" aria-labelledby="difference-title">
    <div class="container-x">
        <h2 id="difference-title" class="sr-only">The GoAsianTours Difference</h2>
        <ul class="grid grid-cols-1 gap-12 text-center sm:grid-cols-2 lg:grid-cols-4">
            @foreach($items as [$icon, $t, $d])
                <li>
                    <img src="{{ asset('images/site/icons/difference-'.$icon.'.png') }}" alt="" width="320" height="220" loading="lazy" class="mx-auto h-[7.3rem] w-auto">
                    <h3 class="mt-5 font-display text-[1.1875rem] uppercase leading-none">{{ $t }}</h3>
                    <p class="mx-auto mt-5 max-w-[15rem] text-[1.0625rem] leading-normal">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
