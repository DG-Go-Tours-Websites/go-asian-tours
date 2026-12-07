{{-- "Our Travelers Say It Best": review cards on a dark photo band, as on goasiantours.com. Shows only the reviews switched on
     in Admin > Testimonials (the copied ones are off until confirmed), and nothing at all when there are none.
     Vars: $testimonials (collection), $title (optional) --}}
@php
    $list = collect($testimonials ?? [])->take(12);
    $bg = \App\Models\Media::byStem('gat-band-reviews');
@endphp
@if($list->isNotEmpty())
<section class="relative isolate overflow-hidden py-20 text-white sm:py-24" aria-labelledby="reviews-title">
    @if($bg)<x-picture :path="$bg->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-pine/70" aria-hidden="true"></div>
    <div class="container-x">
        <p class="gat-eyebrow on-dark">Testimonials</p>
        <h2 id="reviews-title" class="gat-h2 mt-3 max-w-md !text-white">{{ $title ?? 'Our Travelers Say It Best' }}</h2>
        <div data-carousel="all" data-carousel-light class="mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach($list as $t)
                <figure class="flex w-[85%] shrink-0 snap-start flex-col items-center bg-brand-pine px-6 py-8 text-center sm:w-[calc(50%-0.7rem)] lg:w-[calc(33.333%-0.85rem)]">
                    @if($t->photo)<x-picture :path="$t->photo" alt="" sizes="48px" class="size-12 rounded-full object-cover"/>@endif
                    <figcaption class="mt-3 font-bold">{{ $t->name }}</figcaption>
                    <span class="mt-1 flex text-brand-gold" aria-label="5 out of 5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star" class="size-3.5 fill-current"/>@endfor</span>
                    @if($t->source)<p class="mt-2 text-xs text-white/75">{{ $t->source }}</p>@endif
                    <blockquote class="mt-5 text-sm leading-relaxed text-white/90">{{ $t->quote }}</blockquote>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif
