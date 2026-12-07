{{-- Package card as on goasiantours.com: 300px photo with the title (Mansory 22px light), "- subtitle (N Days / N Nights)" and the
     card's rating ("4.9 ★ 24 reviews", copied from the source listing) over a dark fade; white body with "From" + the price in
     Satoshi bold, PACKAGE INCLUSIONS (copper ticks), a "More details" link and a full-width teal GET QUOTE button. --}}
@props(['package', 'level' => 3])
@php
    $p = $package;
    $cover = $p->coverPath();
    $incl = array_slice(array_values(array_filter((array) $p->inclusions)), 0, 4);
    $duration = ($p->nights + 1).' Days / '.$p->nights.' Night'.($p->nights === 1 ? '' : 's');
@endphp
<article {{ $attributes->merge(['class' => 'flex flex-col bg-white shadow-[0_4px_14px_-4px_rgb(1_26_29/.25)]']) }}>
    <a href="{{ $p->url() }}" class="gat-tile h-[16rem] bg-brand-pine sm:h-[18.75rem]">
        @if($cover)<x-picture :path="$cover" alt="" sizes="(min-width: 1024px) 26rem, 85vw" class="h-full w-full object-cover"/>@endif
        @if($p->is_best_seller)<span class="absolute right-3 top-3 z-10 bg-brand-copper px-3 py-1.5 text-xs font-bold uppercase tracking-wide text-white">Best Seller</span>@endif
        <span class="absolute inset-x-5 bottom-5 z-10">
            <h{{ $level }} class="font-display text-[1.375rem] font-light uppercase leading-none text-white [text-wrap:wrap]">{{ $p->title }}</h{{ $level }}>
            <span class="mt-3 block whitespace-pre-wrap text-sm font-light leading-tight text-white">{{ $p->subtitle ? '- '.$p->subtitle.'  ' : '' }}({{ $duration }})</span>
            @if($p->rating && $p->review_count)
                <span class="mt-2.5 flex items-center gap-1.5 text-[0.8125rem] leading-none text-white">{{ number_format((float) $p->rating, 1) }}
                    <x-icon name="star" class="size-3.5 fill-brand-gold text-brand-gold"/><span class="underline underline-offset-2">{{ $p->review_count }} reviews</span></span>
            @endif
        </span>
    </a>
    <div class="flex flex-1 flex-col px-5 pb-5 pt-6">
        @if($p->price_from)
            <p class="flex items-baseline gap-2 text-brand-copper"><span class="text-[1.75rem] font-medium leading-none">From</span> <span class="text-[2.25rem] font-bold leading-none sm:text-[2.8125rem]">${{ number_format($p->price_from) }}</span></p>
        @else
            <p class="font-display text-xl text-brand-copper">Price on request</p>
        @endif
        @if($incl)
            <p class="mt-5 font-display text-lg font-medium uppercase leading-none text-brand-pine-dark">Package inclusions:</p>
            <ul class="mt-4 grid grid-cols-2 gap-x-3 gap-y-1">
                @foreach($incl as $i)
                    <li class="flex items-center gap-2"><span class="grid size-4 shrink-0 place-items-center rounded-full bg-brand-copper text-white"><x-icon name="check" class="size-2.5"/></span>{{ $i }}</li>
                @endforeach
            </ul>
        @endif
        <div class="mt-auto pt-8">
            <a href="{{ $p->url() }}" class="font-display text-brand-teal underline underline-offset-4 hover:text-brand-copper">More details<span class="sr-only"> about {{ $p->title }}</span></a>
            <button type="button" class="btn btn-teal btn-sm mt-4 w-full" data-title="Get a quote: {{ $p->title }}"
                    @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get Quote <x-icon name="arrow-right" class="size-4"/></button>
        </div>
    </div>
</article>
