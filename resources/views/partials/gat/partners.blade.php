{{-- "Our Partners": the sister travel brands' logos on a dark pine band, as on goasiantours.com (logos in public/images/partners,
     copied 2026-12-07; edit the list here) --}}
@php
    $partners = [
        ['go-iceland-tour', 'Go Iceland Tours', 633, 217],
        ['go-euro', 'Go Euro Golf', 633, 217],
        ['go-irish-tour', 'Go Irish Tours', 1774, 641],
        ['go-italy', 'Go Italy Tours', 633, 217],
        ['go-rail-tours', 'Go Rail Tours', 633, 217],
        ['dream-trip-scotland', 'Dream Trips Scotland', 633, 217],
        ['go-scotland', 'Go Scottish Tours', 633, 217],
    ];
@endphp
<section class="bg-[#223a3d] py-20 text-white lg:pb-[8.75rem] lg:pt-[5.6rem]" aria-labelledby="partners-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'partners-title', 'ornament' => 'partners', 'lead' => 'Our', 'title' => 'Partners', 'dark' => true])
        <ul data-carousel="md" data-carousel-light class="-mx-4 flex snap-x snap-mandatory overflow-x-auto px-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:overflow-visible md:px-0 mx-auto mt-14 max-w-[80rem] items-center md:flex-wrap md:justify-center md:gap-x-5 md:gap-y-10 lg:mt-[4.4rem] lg:gap-y-16">
            @foreach($partners as [$file, $name, $w, $h])
                <li class="w-1/2 shrink-0 snap-start px-3 md:w-[30%] md:px-0 lg:w-[18.75rem]"><img src="{{ asset('images/partners/'.$file.'.png') }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $name }}" loading="lazy" decoding="async" class="mx-auto h-auto max-h-[6.5rem] w-full object-contain"></li>
            @endforeach
        </ul>
    </div>
</section>
