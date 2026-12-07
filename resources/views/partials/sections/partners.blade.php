{{-- 10b. PARTNERS: sister travel brands, scrolling logo strip (logos in public/images/partners) --}}
@php
    $partners = [   // the partner strip of goasiantours.com (logos copied 2026-12-07)
        ['go-euro', 'Go Euro', 633, 217],
        ['go-iceland-tour', 'Go Iceland Tour', 633, 217],
        ['go-italy', 'Go Italy', 633, 217],
        ['go-rail-tours', 'Go Rail Tours', 633, 217],
        ['go-irish-tour', 'Go Irish Tour', 1774, 641],
        ['dream-trip-scotland', 'Dream Trip Scotland', 633, 217],
        ['go-scotland', 'Go Scotland', 633, 217],
    ];
@endphp
@php $light = $light ?? false; @endphp
<section class="relative {{ $light ? 'bg-white text-brand-pine' : ($bg ?? 'bg-brand-pine').' text-white' }} py-14 sm:py-16" aria-labelledby="partners-title">
    <div class="container-x grid gap-10 lg:grid-cols-[minmax(0,26rem)_1fr] lg:items-center">
        <div class="lg:border-r {{ $light ? 'lg:border-brand-pine/15' : 'lg:border-white/15' }} lg:pr-10">
            <p class="eyebrow {{ $light ? 'text-brand-copper-dark' : 'text-brand-gold' }}">Our trusted global travel partners</p>
            <h2 id="partners-title" class="mt-4 {{ $light ? 'text-brand-pine' : 'text-white' }}">Our Partners</h2>
            <span class="flag-rule" aria-hidden="true"></span>
            <p class="mt-5 text-base sm:text-lg {{ $light ? 'text-ink-soft' : 'text-white/85' }}">Specialist travel brands, each an expert in its own region, working together to craft journeys worth remembering.</p>
        </div>
        <div class="min-w-0 overflow-hidden ">
        <div class="marquee [mask-image:linear-gradient(to_right,transparent,#000_8%,#000_92%,transparent)]" aria-label="Our partner travel brands">
            <div class="marquee-track items-center gap-14 pr-14" style="animation-duration: 40s">
                @foreach([false, true] as $dup)
                    @foreach($partners as [$file, $name, $w, $h])
                        <img src="{{ asset('images/partners/'.$file.'.png') }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $dup ? '' : $name }}" @if($dup) aria-hidden="true" @endif
                             loading="lazy" decoding="async" class="h-12 sm:h-14 w-auto max-w-none shrink-0 {{ $light ? 'invert opacity-75' : 'opacity-80' }} hover:opacity-100 transition">
                    @endforeach
                @endforeach
            </div>
        </div>
        </div>
    </div>
</section>
