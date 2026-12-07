{{-- "Exclusive Offers Just for You" photo band, as on goasiantours.com (home and country pages). Opens the quote modal. --}}
@php $bg = \App\Models\Media::byStem('gat-band-offer'); @endphp
<section class="relative isolate overflow-hidden py-28 text-center text-white lg:pb-52 lg:pt-56" aria-labelledby="offer-title">
    @if($bg)<x-picture :path="$bg->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-pine-dark/50" aria-hidden="true"></div>
    <div class="container-x">
        <img src="{{ asset('images/site/ornament-flourish.png') }}" alt="" width="109" height="26" loading="lazy" class="gat-ornament mb-10 w-[109px] brightness-0 invert lg:mb-20">
        <h2 id="offer-title" class="gat-h2 xl !text-white">Exclusive Offers Just for You</h2>
        <p class="mx-auto mt-5 max-w-[34rem] text-lg leading-normal [text-wrap:wrap]">Now is the perfect time to plan your next journey. Enjoy limited-time savings on our premium, tailor-made tours across Asia. Secure your dream getaway today—luxury, culture, and comfort await.</p>
        <button type="button" class="btn btn-outline-light mt-12 bg-white/20 text-2xl lg:mt-16" data-title="Get an exclusive offer" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Offer</button>
    </div>
</section>
