{{-- "Consult with our Travel Specialists at <phone> [GET QUOTE]" strip under the hero, as on goasiantours.com --}}
@php $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? ''); @endphp
<div class="bg-brand-frost">
    <div class="container-x flex flex-wrap items-center justify-center gap-x-10 gap-y-3 py-3 text-center sm:justify-between">
        <p class="font-display text-lg">Consult with our Travel Specialists at</p>
        @if($tel)<a href="tel:{{ $tel }}" class="inline-flex items-center gap-2 font-display text-xl text-brand-copper hover:text-brand-copper-dark"><x-icon name="phone" class="size-5 text-ink-soft"/>{{ $site['phone_display'] ?: $site['phone'] }}</a>@endif
        <button type="button" class="btn btn-primary btn-sm" @click="$store.modal.show()">Get Quote <x-icon name="arrow-right" class="size-4"/></button>
    </div>
</div>
