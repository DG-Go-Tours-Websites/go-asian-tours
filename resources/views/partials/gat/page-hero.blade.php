{{-- Inner-page photo hero as on goasiantours.com (About, Why Us, Meet The Team, Testimonial, ...): 600px photo under the fixed
     pine header (pages set @section('dark_header')), the page h1 in Mansory regular, centred, or on the left with a short text.
     Vars: $image (Media), $title, $text (optional plain text), $align ('center'|'left'),
     $size (title size on desktop in px as on the source: 70 (two lines), 75, 85, 90 (default), 100 or 110), $short (467px tall, Contact). The photo is preloaded. --}}
@php
    $left = ($align ?? 'center') === 'left';
    $titleSize = ['60' => 'text-[2.5rem] sm:text-5xl lg:text-[3.75rem]', '70' => 'text-[2.75rem] sm:text-6xl lg:text-[4.375rem] lg:leading-[1.3] lg:max-w-[48rem] lg:mx-auto', '75' => 'text-5xl sm:text-6xl lg:text-[4.6875rem]', '85' => 'text-5xl sm:text-7xl lg:text-[5.3125rem]',
        '90' => 'text-[3.25rem] sm:text-7xl lg:text-[5.625rem]', '100' => 'text-[3.25rem] sm:text-7xl lg:text-[6.25rem]', '110' => 'text-[3.25rem] sm:text-7xl lg:text-[6.875rem]'][(string) ($size ?? ($left ? 110 : 90))];
@endphp
@if($image)
    @push('head')
        <link rel="preload" as="image" href="{{ $image->url(1280) }}" imagesrcset="{{ $image->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
<section class="relative isolate flex min-h-[26rem] items-center overflow-hidden pb-14 pt-32 text-white sm:min-h-[30rem] lg:pt-[5.5rem] {{ ($short ?? false) ? 'lg:h-[29.1875rem]' : 'lg:h-[37.5rem]' }} {{ $left ? 'lg:pb-[4.5rem]' : 'text-center lg:pb-[1.75rem]' }}" aria-labelledby="page-title">
    @if($image)<x-picture :path="$image->path" :alt="$image->alt ?? ''" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    {{-- light shade so the white title stays readable (WCAG AA) on any photo --}}
    <div class="absolute inset-0 -z-10 {{ $left ? 'bg-gradient-to-r from-black/55 via-black/25 to-transparent' : 'bg-black/30' }}" aria-hidden="true"></div>
    <div class="container-x w-full">
        <h1 id="page-title" class="font-display font-normal normal-case leading-none text-white {{ $titleSize }} {{ $left ? 'max-sm:text-center' : '' }}">{{ $title }}</h1>
        @if(! empty($text))<p class="mt-6 max-w-[41.25rem] text-lg leading-[1.25] text-white lg:text-xl {{ $left ? 'max-sm:mx-auto max-sm:text-center' : 'mx-auto' }}">{{ $text }}</p>@endif
    </div>
</section>
