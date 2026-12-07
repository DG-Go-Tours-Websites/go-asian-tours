{{-- "Our Partners": the sister travel brands' logos on a pine band, as on goasiantours.com (logos in public/images/partners,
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
<section class="bg-brand-pine py-20 text-white sm:py-24" aria-labelledby="partners-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'partners-title', 'ornament' => 'partners', 'lead' => 'Our', 'title' => 'Partners', 'dark' => true])
        <ul class="mx-auto mt-12 flex max-w-5xl flex-wrap items-center justify-center gap-x-10 gap-y-8">
            @foreach($partners as [$file, $name, $w, $h])
                <li><img src="{{ asset('images/partners/'.$file.'.png') }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $name }}" loading="lazy" decoding="async" class="h-14 w-auto sm:h-16"></li>
            @endforeach
        </ul>
    </div>
</section>
