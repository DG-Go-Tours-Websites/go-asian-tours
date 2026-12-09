{{-- Section title as on goasiantours.com: a hand-drawn copper ornament, then an uppercase Mansory title, optionally in two lines
     (a 30px light lead line, then the 40px main line; 'size' => 'xl' = 48px, as Featured Packages, the Standard and the offer band).
     Vars: $id, $title, $lead (optional), $ornament (file in public/images/site, optional), $size, $intro (optional), $dark (bool),
     $center (bool, default true), $tag (default h2), $titleClass (optional, e.g. a colour). --}}
@php
    // file, natural width/height, width shown on the source
    $orn = ['diamond' => ['ornament-diamond.png', 60, 53, 50], 'flourish' => ['ornament-flourish.png', 109, 26, 109], 'keys' => ['ornament-keys.webp', 98, 88, 50],
        'crown' => ['ornament-crown.webp', 180, 81, 90], 'camera' => ['ornament-camera.png', 132, 84, 95], 'partners' => ['ornament-partners.png', 124, 25, 124]][$ornament ?? ''] ?? null;
    $center = $center ?? true;
    $tag = $tag ?? 'h2';
    $xl = ($size ?? null) === 'xl';
@endphp
<div class="{{ $center ? 'text-center' : 'mobile-center' }}">
    @if($orn)<img src="{{ asset('images/site/'.$orn[0]) }}" alt="" width="{{ $orn[1] }}" height="{{ $orn[2] }}" loading="lazy" class="{{ $center ? 'gat-ornament' : 'max-lg:mx-auto' }} {{ $xl ? 'mb-10 lg:mb-14' : 'mb-8 lg:mb-10' }} h-auto" style="width: {{ $orn[3] }}px">@endif
    <{{ $tag }} @isset($id) id="{{ $id }}" @endisset class="gat-h2 {{ $xl ? 'xl' : '' }} {{ ($dark ?? false) ? '!text-white' : '' }} {{ $titleClass ?? '' }}">@if(! empty($lead))<span class="gat-lead">{{ $lead }}</span>@endif{{ $title }}</{{ $tag }}>
    @if(! empty($intro))<p class="{{ $center ? 'mx-auto' : '' }} mt-4 max-w-2xl text-lg {{ ($dark ?? false) ? 'text-white/85' : 'text-ink-soft' }}">{{ $intro }}</p>@endif
</div>
