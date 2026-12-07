{{-- Footer copied from goasiantours.com (2026-12-07): light grey, Call Now / Email / Address, Pages (the source's seven links),
     Destination (the four countries the source lists), copper logo + blurb; dark pine bottom bar with the copyright and social icons. --}}
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $logoSrc = asset('images/site/logo.webp').'?v='.@filemtime(public_path('images/site/logo.webp'));
    $social = array_filter(['facebook' => $site['facebook_url'] ?? '', 'instagram' => $site['instagram_url'] ?? '', 'tiktok' => $site['tiktok_url'] ?? '']);
@endphp
<footer class="bg-[#fcfcfc] text-brand-pine-dark {{ trim(View::yieldContent('flush_footer')) ? '' : 'mt-16' }}">
    <div class="container-x grid grid-cols-2 gap-x-6 gap-y-10 py-14 sm:py-16 lg:grid-cols-[29.4rem_13rem_17rem_1fr] lg:gap-0 lg:pb-[6.5rem] lg:pt-[7rem]">
        <ul class="col-span-2 space-y-9 sm:col-span-1 lg:pl-2.5">
            @if($tel)
                <li><span class="flex items-center gap-3 font-display text-xl font-medium uppercase leading-none"><x-icon name="phone" class="size-6 text-ink-soft"/> Call Now</span>
                    <a class="mt-3 block font-display text-[1.75rem] font-medium text-brand-copper-dark hover:text-brand-copper sm:text-[2.1875rem]" href="tel:{{ $tel }}">{{ $site['phone_display'] ?: $site['phone'] }}</a></li>
            @endif
            @if(!empty($site['email']))
                <li><span class="flex items-center gap-3 font-display text-xl font-medium uppercase leading-none"><x-icon name="mail" class="size-6 text-ink-soft"/> Email</span>
                    <a class="mt-4 block text-lg font-medium hover:text-brand-copper" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li>
            @endif
            @if(!empty($site['address']))
                <li><span class="flex items-center gap-3 font-display text-xl font-medium uppercase leading-none"><x-icon name="mail" class="size-6 text-ink-soft"/> Address</span>
                    <span class="mt-4 block max-w-[15rem] text-lg leading-[1.3]">{{ $site['address'] }}</span></li>
            @endif
        </ul>
        <nav aria-label="Pages">
            <p class="font-display text-[1.375rem] font-medium uppercase leading-none">Pages</p>
            <ul class="mt-6 space-y-1.5 text-lg leading-snug">
                @foreach([['home', 'Home'], ['destinations.index', 'Destinations'], ['about', 'About Us'], ['faqs', 'FAQs'], ['contact', 'Contact Us'], ['privacy', 'Privacy Policy'], ['terms', 'Terms and Conditions']] as [$r, $label])
                    <li><a class="{{ request()->routeIs($r) ? 'text-brand-copper' : 'hover:text-brand-copper' }}" href="{{ route($r) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
        <nav aria-label="Destinations">
            <p class="font-display text-[1.375rem] font-medium uppercase leading-none">Destination</p>
            <ul class="mt-6 space-y-1.5 text-lg leading-snug">
                @foreach(\App\Models\Destination::where('is_active', true)->whereIn('slug', ['japan', 'thailand', 'vietnam', 'singapore'])->orderBy('sort')->get(['name', 'slug']) as $d)
                    <li><a class="{{ request()->is('destinations/'.$d->slug) ? 'text-brand-copper' : 'hover:text-brand-copper' }}" href="{{ route('destinations.show', $d->slug) }}">{{ $d->name }}</a></li>
                @endforeach
            </ul>
        </nav>
        <div class="col-span-2 border-t border-ink/10 pt-8 text-center sm:col-span-1 sm:border-0 sm:pt-0 sm:text-left">
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="309" height="98" class="mx-auto h-auto w-[15rem] sm:mx-0 lg:w-[19.3rem]" loading="lazy">
            <p class="mx-auto mt-6 max-w-[22.4rem] text-lg leading-[1.67] sm:mx-0">{{ $site['footer_text'] }}</p>
        </div>
    </div>
    <div class="bg-[#223a3d] text-white">
        <div class="container-x flex flex-wrap items-center justify-center gap-3 py-6 text-center sm:justify-between sm:py-9 sm:text-left lg:px-10">
            <p class="text-lg">&copy; {{ date('Y') }} GoAsianTours&nbsp; All rights reserved</p>
            @if($social)
                <ul class="flex gap-3">
                    @foreach($social as $name => $url)
                        <li><a class="grid size-9 place-items-center hover:text-brand-clay" href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($name) }} (opens in a new tab)"><x-icon :name="$name" class="size-6"/></a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</footer>
