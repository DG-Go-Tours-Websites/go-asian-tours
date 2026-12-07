{{-- Footer copied from goasiantours.com (2026-12-07): light grey, Call Now / Email / Address, Pages, Destination, copper logo
     + blurb; pine bottom bar with the copyright and social icons. --}}
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $logoSrc = asset('images/site/logo.webp').'?v='.@filemtime(public_path('images/site/logo.webp'));
    $social = array_filter(['facebook' => $site['facebook_url'] ?? '', 'instagram' => $site['instagram_url'] ?? '', 'tiktok' => $site['tiktok_url'] ?? '']);
@endphp
<footer class="bg-[#fafafa] text-ink {{ trim(View::yieldContent('flush_footer')) ? '' : 'mt-16' }}">
    <div class="container-x grid grid-cols-2 gap-x-6 gap-y-10 py-12 sm:py-16 lg:grid-cols-[1.3fr_0.7fr_0.8fr_1.3fr] lg:gap-10">
        <ul class="col-span-2 space-y-6 sm:col-span-1">
            @if($tel)
                <li><span class="flex items-center gap-3 font-display uppercase"><x-icon name="phone" class="size-5 text-ink-soft"/> Call Now</span>
                    <a class="mt-2 block font-display text-2xl text-brand-copper hover:text-brand-copper-dark" href="tel:{{ $tel }}">{{ $site['phone_display'] ?: $site['phone'] }}</a></li>
            @endif
            @if(!empty($site['email']))
                <li><span class="flex items-center gap-3 font-display uppercase"><x-icon name="mail" class="size-5 text-ink-soft"/> Email</span>
                    <a class="mt-2 block text-sm hover:text-brand-copper" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li>
            @endif
            @if(!empty($site['address']))
                <li><span class="flex items-center gap-3 font-display uppercase"><x-icon name="pin" class="size-5 text-ink-soft"/> Address</span>
                    <span class="mt-2 block max-w-[16rem] text-sm">{{ $site['address'] }}</span></li>
            @endif
        </ul>
        <nav aria-label="Pages">
            <p class="font-display text-lg uppercase">Pages</p>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a class="{{ request()->routeIs('home') ? 'text-brand-copper' : 'hover:text-brand-copper' }}" href="{{ route('home') }}">Home</a></li>
                <li><a class="hover:text-brand-copper" href="{{ route('destinations.index') }}">Destinations</a></li>
                <li><a class="hover:text-brand-copper" href="{{ route('packages.index') }}">All Packages</a></li>
                <li><a class="hover:text-brand-copper" href="{{ route('about') }}">About Us</a></li>
                <li><a class="hover:text-brand-copper" href="{{ route('why') }}">Why Us?</a></li>
                <li><a class="hover:text-brand-copper" href="{{ route('faqs') }}">FAQs</a></li>
                <li><a class="hover:text-brand-copper" href="{{ route('blog.index') }}">Articles</a></li>
                <li><a class="hover:text-brand-copper" href="{{ route('contact') }}">Contact Us</a></li>
                <li><a class="hover:text-brand-copper" href="{{ route('privacy') }}">Privacy Policy</a></li>
                <li><a class="hover:text-brand-copper" href="{{ route('terms') }}">Terms and Conditions</a></li>
            </ul>
        </nav>
        <nav aria-label="Destinations">
            <p class="font-display text-lg uppercase">Destination</p>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach(\App\Models\Destination::where('is_active', true)->orderBy('sort')->take(8)->get(['name', 'slug']) as $d)
                    <li><a class="hover:text-brand-copper" href="{{ route('destinations.show', $d->slug) }}">{{ $d->name }}</a></li>
                @endforeach
                <li><a class="font-bold text-brand-teal hover:text-brand-copper" href="{{ route('destinations.index') }}">All destinations</a></li>
            </ul>
        </nav>
        <div class="col-span-2 border-t border-ink/10 pt-8 text-center sm:col-span-1 sm:border-0 sm:pt-0 sm:text-left">
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="309" height="98" class="mx-auto h-16 w-auto sm:mx-0" loading="lazy">
            <p class="mx-auto mt-5 max-w-sm text-sm leading-relaxed sm:mx-0">{{ $site['footer_text'] }}</p>
        </div>
    </div>
    <div class="bg-brand-pine text-white">
        <div class="container-x flex flex-wrap items-center justify-center gap-3 py-4 text-center sm:justify-between sm:text-left">
            <p class="text-sm">&copy; {{ date('Y') }} {{ $site['brand_name'] }}. All rights reserved</p>
            @if($social)
                <ul class="flex gap-4">
                    @foreach($social as $name => $url)
                        <li><a class="grid size-8 place-items-center hover:text-brand-clay" href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($name) }} (opens in a new tab)"><x-icon :name="$name" class="size-5"/></a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</footer>
