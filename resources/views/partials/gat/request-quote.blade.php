{{-- Closing "Request a quote" band with the phone number, as at the bottom of every goasiantours.com page --}}
@php $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? ''); @endphp
<section class="gat-section-grey py-14 text-center sm:py-16" aria-labelledby="rq-title">
    <div class="container-x max-w-3xl">
        <h2 id="rq-title" class="font-display text-xl leading-snug sm:text-2xl">Take the first step toward your tailored adventure. Request your personalized quote and let us bring your dream trip to life.</h2>
        <button type="button" class="btn btn-primary mt-6" @click="$store.modal.show()">Request A Quote</button>
        @if($tel)
            <p class="mt-6 font-display text-lg">Consult with our Travel Specialist at</p>
            <a href="tel:{{ $tel }}" class="mt-2 inline-flex items-center gap-3 text-3xl hover:text-brand-copper"><x-icon name="phone" class="size-7 text-ink-soft"/>{{ $site['phone_display'] ?: $site['phone'] }}</a>
        @endif
    </div>
</section>
