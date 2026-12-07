{{-- "STAY CONNECTED ON SPECIAL OFFERS / Subscribe to Our Newsletter" photo band, as on the goasiantours.com package pages. The
     sign-up goes through the one enquiry path (form_name newsletter: email, the fixed consent text and reCAPTCHA) and answers
     on the page; it never opens the thank-you page.
     Var: $newsletterPhoto (media stem; default the package-page pagoda, About/Why Us pass 'gat-band-falls' as on the source). --}}
@php $bg = \App\Models\Media::byStem($newsletterPhoto ?? 'gat-band-newsletter') ??\App\Models\Media::byStem('gat-band-offer'); @endphp
<section id="newsletter" class="relative isolate scroll-mt-28 overflow-hidden py-24 text-center text-white lg:py-[11.5rem]" aria-labelledby="newsletter-title">
    @if($bg)<x-picture :path="$bg->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-pine-dark/60" aria-hidden="true"></div>
    <div class="container-x">
        <h2 id="newsletter-title" class="font-display text-2xl font-medium uppercase leading-tight text-white sm:text-[2.1875rem]">Stay connected on special offers</h2>
        <p class="mt-4 text-xl sm:text-[1.75rem]">Subscribe to Our Newsletter</p>
        <div class="mx-auto mt-8 max-w-[37rem] text-left [&_.field-input]:rounded-none [&_.field-input]:border-white [&_label]:!text-white/90 [&_.field-error]:!text-white">
            <x-enquiry-form form-id="newsletter-form" form-name="newsletter" :newsletter="true"/>
        </div>
    </div>
</section>
