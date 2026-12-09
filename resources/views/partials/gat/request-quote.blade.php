{{-- Closing "Request a quote" band with the phone number, as at the bottom of every goasiantours.com page --}}
@php $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? ''); @endphp
<section class="gat-section-grey py-14 text-center lg:py-[3.95rem]" aria-labelledby="rq-title">
    <div class="container-x max-w-[60rem]">
        <h2 id="rq-title" class="font-display text-xl font-normal normal-case leading-[1.33] sm:text-2xl">Take the first step toward your tailored adventure. Request your personalized quote and let us bring your dream trip to life.</h2>
        <button type="button" class="btn btn-primary btn-sm mt-8 min-w-[15.8rem] px-[1.875rem] py-[0.9375rem] text-xl font-normal" @click="$store.modal.show()">Request A Quote</button>
        @if($tel)
            <p class="mt-8 font-display text-[1.375rem] text-brand-pine-dark">Consult with our Travel Specialist at</p>
            <a href="tel:{{ $tel }}" class="mt-3 inline-flex items-center gap-4 font-sans text-[2rem] leading-none hover:text-brand-copper sm:text-[2.625rem]"><x-icon name="phone" class="size-8 text-ink-soft"/>{{ $site['phone_display'] ?: $site['phone'] }}</a>
        @endif
    </div>
</section>
