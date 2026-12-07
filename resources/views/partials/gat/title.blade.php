{{-- Section title as on goasiantours.com: a hand-drawn copper ornament, then an uppercase Mansory title, optionally in two lines
     (a smaller lead line, then the main line). Vars: $id, $title, $lead (optional), $ornament (file in public/images/site, optional),
     $intro (optional), $dark (bool), $center (bool, default true), $tag (default h2). --}}
@php
    $orn = ['diamond' => ['ornament-diamond.png', 60, 53], 'flourish' => ['ornament-flourish.png', 109, 26], 'keys' => ['ornament-keys.webp', 98, 88],
        'crown' => ['ornament-crown.webp', 180, 81], 'camera' => ['ornament-camera.png', 132, 84], 'partners' => ['ornament-partners.png', 124, 25]][$ornament ?? ''] ?? null;
    $center = $center ?? true;
    $tag = $tag ?? 'h2';
@endphp
<div class="{{ $center ? 'text-center' : 'mobile-center' }}">
    @if($orn)<img src="{{ asset('images/site/'.$orn[0]) }}" alt="" width="{{ $orn[1] }}" height="{{ $orn[2] }}" loading="lazy" class="{{ $center ? 'gat-ornament' : 'max-lg:mx-auto' }} mb-6 h-auto" style="width: {{ round($orn[1] * 0.75) }}px">@endif
    <{{ $tag }} @isset($id) id="{{ $id }}" @endisset class="gat-h2 {{ ($dark ?? false) ? '!text-white' : '' }}">@if(! empty($lead))<span class="gat-lead">{{ $lead }}</span>@endif{{ $title }}</{{ $tag }}>
    @if(! empty($intro))<p class="{{ $center ? 'mx-auto' : '' }} mt-4 max-w-2xl {{ ($dark ?? false) ? 'text-white/85' : 'text-ink-soft' }}">{{ $intro }}</p>@endif
</div>
