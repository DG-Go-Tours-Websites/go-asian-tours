{{-- Contact Us, laid out like goasiantours.com/contact-us: survey hero, contact information boxes left, the enquiry form
     in an orange frame right, Google Maps link, testimonials. Contact details: Admin > Site settings. --}}
@extends('layouts.inner', ['wide' => true, 'contactToday' => false, 'heroText' => 'Fill out the quick form below and one of our Travel Designers will respond within 24 hours.'])

@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $phoneShown = $site['phone_display'] ?: ($site['phone'] ?? '');
    $address = $site['address'] ?? '';
    $boxes = array_filter([
        ($site['email'] ?? '') ? ['mail', 'Email:', $site['email'], 'mailto:'.$site['email']] : null,
        $tel ? ['phone', 'Telephone:', $phoneShown.'', 'tel:'.$tel] : null,
        ($site['opening_hours'] ?? '') ? ['clock', 'Opening hours:', $site['opening_hours'], null] : null,
        $address ? ['pin', 'Location:', $address, 'https://www.google.com/maps/search/?api=1&query='.urlencode($address)] : null,
    ]);
@endphp

@section('main')
    <div class="grid items-start gap-12 lg:grid-cols-2">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-brand-pine">Contact Information</h2>
            @if(trim(strip_tags($content)) !== '')<div class="gat-prose mt-4">{!! $content !!}</div>@endif
            <ul class="mt-6 space-y-4">
                @foreach($boxes as [$ic, $label, $value, $href])
                    <li>
                        <{{ $href ? 'a' : 'div' }} @if($href) href="{{ $href }}" @endif @if($href && str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="flex items-center gap-5 rounded-lg border border-brand-copper/20 bg-white px-6 py-4 shadow-[0_2px_10px_rgb(203_76_70/0.25)] hover:border-brand-copper/50">
                            <x-icon :name="$ic" class="size-6 shrink-0 text-brand-copper"/>
                            <span><span class="block font-semibold text-ink">{{ $label }}</span><span class="block text-[1.05rem] font-semibold text-ink-soft">{!! nl2br(e($value)) !!}</span></span>
                        </{{ $href ? 'a' : 'div' }}>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="border-[6px] border-brand-clay bg-white p-5 sm:p-7">
            <h2 class="text-center text-xl font-bold">Send us a message</h2>
            <p class="mb-5 mt-1 text-center text-sm text-ink-soft">One of our Travel Designers will respond within 24 hours.</p>
            <x-enquiry-form form-id="contact" form-name="contact" :extras="true" submit-label="Submit"/>
        </div>
    </div>
    @if($address)
        <div class="mt-16 text-center">
            <h2 class="text-2xl font-extrabold">Find Us on Google Maps</h2>
            <a class="btn btn-outline-blue mt-4" target="_blank" rel="noopener"
               href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}"><x-icon name="pin" class="size-4"/> Open our office in Google Maps</a>
        </div>
    @endif
@endsection
