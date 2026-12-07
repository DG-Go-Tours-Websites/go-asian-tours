{{-- "Consult with our Travel Specialists at <phone> [GET QUOTE]": on goasiantours.com a bar fixed to the bottom of the window on
     desktops (every public page; three equal columns: text, phone, button). Included once by layouts/app; the spacer keeps the
     footer's last row clear of it. Phones and tablets get partials/mobile-cta instead. --}}
@php $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? ''); @endphp
<div class="hidden h-[4.75rem] lg:block" aria-hidden="true"></div>
<aside aria-label="Talk to a travel specialist" class="fixed inset-x-0 bottom-0 z-30 hidden bg-brand-frost lg:block">
    <div class="grid grid-cols-3 items-center px-[1.5625rem] py-3.5">
        <p class="font-display text-[1.375rem] text-brand-pine">Consult with our Travel Specialists at</p>
        @if($tel)<a href="tel:{{ $tel }}" class="ml-8 inline-flex items-center gap-3 justify-self-start font-display text-[1.625rem] text-brand-copper-dark hover:text-brand-copper"><x-icon name="phone" class="size-6 text-ink-soft"/>{{ $site['phone_display'] ?: $site['phone'] }}</a>@endif
        <button type="button" class="btn btn-primary btn-sm ml-14 justify-self-start" @click="$store.modal.show()">Get Quote <x-icon name="arrow-right" class="size-4"/></button>
    </div>
</aside>
