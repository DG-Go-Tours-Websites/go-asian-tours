{{-- "Testimonials / Our Travelers Say It Best": review cards on a dark photo band, as on goasiantours.com (avatar, name, five stars,
     the source's "4 days ago" line, the review and "See it on Google"; square arrows top right, bars under the cards).
     Shows the reviews switched on in Admin > Testimonials, nothing when there are none. Vars: $testimonials, $title (optional), $reviewsPhoto (optional media path) --}}
@php
    $list = collect($testimonials ?? [])->take(12);
    // a country page passes its own photo ($reviewsPhoto = media path, Admin > Destinations), as on the source
    $bg = (! empty($reviewsPhoto) ? \App\Models\Media::forPath($reviewsPhoto) : null) ?? \App\Models\Media::byStem('gat-band-reviews');
@endphp
@if($list->isNotEmpty())
<section class="relative isolate overflow-hidden py-20 text-white lg:pb-[6.75rem] lg:pt-[3.375rem]" aria-labelledby="reviews-title">
    @if($bg)<x-picture :path="$bg->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-pine-dark/55" aria-hidden="true"></div>
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-6 max-sm:justify-center max-sm:text-center">
            <div>
                <p class="text-xl font-light uppercase leading-none">Testimonials</p>
                <h2 id="reviews-title" class="mt-4 max-w-[19rem] font-display text-[2rem] font-light uppercase leading-[1.2] text-white">{{ $title ?? 'Our Travelers Say It Best' }}</h2>
            </div>
            <div id="reviews-arrows" class="mb-2"></div>
        </div>
        <div data-carousel="all" data-carousel-light data-carousel-arrows="#reviews-arrows" class="mt-12 flex snap-x snap-mandatory gap-[1.875rem] overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:mt-[5.75rem]">
            @foreach($list as $t)
                <figure class="flex w-[85%] shrink-0 snap-start flex-col items-center bg-brand-pine/95 px-8 pb-8 pt-14 text-center lg:pb-[3.75rem] sm:w-[calc(50%-0.94rem)] lg:w-[calc(33.333%-1.25rem)]">
                    @if($t->photo)<x-picture :path="$t->photo" alt="" sizes="56px" class="size-14 rounded-full object-cover"/>@endif
                    <figcaption class="mt-4 text-[0.9375rem] font-medium leading-tight">{{ $t->name }}</figcaption>
                    <span class="mt-1.5 flex gap-0.5 text-brand-gold" role="img" aria-label="5 out of 5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star" class="size-3 fill-current"/>@endfor</span>
                    @if($t->source)<p class="mt-2 text-xs">{{ $t->source }}</p>@endif
                    <blockquote class="mt-8 text-[0.9375rem] leading-normal">{{ $t->quote }}</blockquote>
                    <img src="{{ asset('images/site/see-on-google.webp') }}" alt="See it on Google" width="119" height="16" loading="lazy" class="mt-auto pt-8">
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif
