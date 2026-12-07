{{-- Package card as on goasiantours.com: photo with the title, "- subtitle" and "(N Days / N Nights)" over a dark fade; white body
     with "From $price", PACKAGE INCLUSIONS (copper ticks), a "More details" link and a teal GET QUOTE button. The source's star
     rating and review count are not shown until confirmed (CONTENT_TO_CONFIRM.md). --}}
@props(['package', 'level' => 3])
@php
    $p = $package;
    $cover = $p->coverPath();
    $incl = array_slice(array_values(array_filter((array) $p->inclusions)), 0, 4);
    $duration = ($p->nights + 1).' Days / '.$p->nights.' Night'.($p->nights === 1 ? '' : 's');
@endphp
<article {{ $attributes->merge(['class' => 'flex flex-col bg-white shadow-[0_6px_20px_-8px_rgb(1_26_29/.3)]']) }}>
    <a href="{{ $p->url() }}" class="gat-tile aspect-[4/3] bg-brand-pine">
        @if($cover)<x-picture :path="$cover" alt="" sizes="(min-width: 1024px) 26rem, 85vw" class="h-full w-full object-cover"/>@endif
        <span class="absolute inset-x-4 bottom-4 z-10">
            <h{{ $level }} class="font-display text-xl uppercase leading-tight text-white">{{ $p->title }}</h{{ $level }}>
            <span class="mt-1 block text-[0.78rem] text-white/90">@if($p->subtitle)- {{ $p->subtitle }} @endif({{ $duration }})</span>
        </span>
    </a>
    <div class="flex flex-1 flex-col px-5 pb-5 pt-5">
        @if($p->price_from)
            <p class="font-display text-brand-copper"><span class="text-lg">From</span> <span class="text-3xl">${{ number_format($p->price_from) }}</span></p>
        @else
            <p class="font-display text-lg text-brand-copper">Price on request</p>
        @endif
        @if($incl)
            <p class="mt-4 font-display text-[0.85rem] uppercase">Package inclusions:</p>
            <ul class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5 text-[0.82rem] text-ink-soft">
                @foreach($incl as $i)
                    <li class="flex items-start gap-2 leading-snug"><span class="mt-0.5 grid size-3.5 shrink-0 place-items-center rounded-full bg-brand-copper text-white"><x-icon name="check" class="size-2.5"/></span>{{ $i }}</li>
                @endforeach
            </ul>
        @endif
        <div class="mt-auto pt-6">
            <a href="{{ $p->url() }}" class="text-[0.82rem] text-ink underline underline-offset-2 hover:text-brand-copper">More details<span class="sr-only"> about {{ $p->title }}</span></a>
            <button type="button" class="btn btn-teal mt-4 w-full" data-title="Get a quote: {{ $p->title }}"
                    @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get Quote <x-icon name="arrow-right" class="size-4"/></button>
        </div>
    </div>
</article>
