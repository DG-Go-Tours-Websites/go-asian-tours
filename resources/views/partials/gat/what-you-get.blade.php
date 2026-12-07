{{-- Four drawn icons with a heading, as on goasiantours.com: "What you will get" (About, 26px uppercase) and "The GoAsianTours
     Difference" (Testimonial, 30px). Copy as written on the source. Vars: $getTitle, $getId, $getBig (bool: the 30px heading). --}}
@php
    $getItems = [
        ['about-get-1.png', 95, 'Exclusive access', 'Enjoy skip-the-line entry, private visits, and exclusive events you won’t find on typical tours.'],
        ['about-get-2.png', 140, 'Verified Local Partners', 'Travel with trusted providers who meet top standards for safety, quality, and insider access.'],
        ['about-get-3.png', 68, 'Expert Local guides', 'Multilingual, culturally savvy guides who deliver rich stories and real connections.'],
        ['about-get-4.png', 112, 'Exclusive Deals', 'Enjoy early-bird specials, complimentary upgrades, added amenities, or seasonal discounts.'],
    ];
    $getId = $getId ?? 'get-title';
@endphp
<section class="bg-white pb-16 pt-14 lg:pb-[4.4rem] lg:pt-[4.6rem]" aria-labelledby="{{ $getId }}">
    <div class="container-x">
        <h2 id="{{ $getId }}" class="text-center font-display font-medium leading-tight text-ink {{ ($getBig ?? false) ? 'text-[1.75rem] lg:text-[1.875rem]' : 'text-2xl uppercase lg:text-[1.625rem]' }}">{{ $getTitle ?? 'What you will get' }}</h2>
        <ul data-carousel="md" class="-mx-4 flex snap-x snap-mandatory overflow-x-auto px-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:overflow-visible md:px-0 mt-12 md:grid md:grid-cols-2 md:gap-x-6 md:gap-y-12 lg:grid-cols-4 {{ ($getBig ?? false) ? 'lg:mt-[3.4rem]' : 'lg:mt-[3.75rem]' }}">
            @foreach($getItems as [$gIcon, $gW, $gTitle, $gText])
                <li class="w-1/2 shrink-0 snap-start px-2 md:w-auto md:px-0 text-center">
                    <img src="{{ asset('images/site/'.$gIcon) }}" alt="" width="{{ $gW }}" height="97" class="mx-auto h-[6.0625rem] w-auto" loading="lazy">
                    <h3 class="mt-5 font-display text-[1.1875rem] font-medium uppercase leading-none text-ink">{{ $gTitle }}</h3>
                    <p class="mx-auto mt-5 max-w-[15.2rem] text-[1.0625rem] leading-normal">{{ $gText }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
