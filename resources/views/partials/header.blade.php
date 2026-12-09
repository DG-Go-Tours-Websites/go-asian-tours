@php
    // Header copied from goasiantours.com (2026-12-07): logo, menu Home / Destinations / About Us / FAQs / Contact Us, an outlined
    // Get Quote button; transparent over the hero, pine after scrolling. Destinations and About Us open a mega menu of photo cards
    // (cards, images and blurbs as on the source); the Destinations menu also lists every country by region.
    $m = fn (string $stem) => \App\Models\Media::byStem($stem)?->path;
    $hasReviews = \App\Models\Testimonial::active()->exists();
    $regions = \App\Models\TourType::active()->get(['id', 'name', 'slug']);
    $countries = \App\Models\Destination::where('is_active', true)->orderBy('sort')->get(['name', 'slug']);
    $regionOf = \Database\Seeders\CatalogSeeder::regionForCountry();
    $menus = [
        'destinations' => ['Destinations', route('destinations.index'), [
            ['Japan', route('destinations.show', 'japan'), 'gat-menu-japan', 'From the quiet stillness of Zen gardens to the neon pulse of futuristic cities, Japan invites you into a world shaped by contrast.'],
            ['Thailand', route('destinations.show', 'thailand'), 'gat-menu-thailand', 'Where golden temples, tropical beaches, and street food dreams collide. Adventure, culture, and relaxation—all in one epic trip.'],
            ['Vietnam', route('destinations.show', 'vietnam'), 'gat-menu-vietnam', 'A bold blend of buzzing cities, lush landscapes, and mouthwatering street food. History, adventure, and beauty at every turn.'],
            ['Singapore', route('destinations.show', 'singapore'), 'gat-menu-singapore', 'A sleek city of futuristic skylines, lush gardens, and world-class eats. Small in size, massive in experience.'],
        ]],
        'about' => ['About Us', route('about'), array_values(array_filter([
            ['Who We Are', route('about'), 'gat-about-thumb', 'Go Asian Tours was born from a passion for refined travel and a deep reverence for Asia’s heritage, hospitality, and hidden gems.'],
            ['Meet Our Team', route('team'), 'gat-why-thumb', 'Go Asian Tours was founded from a passion for travel, honoring Asia’s rich heritage, warm hospitality, and captivating hidden gems.'],
            $hasReviews ? ['Testimonials', route('testimonials'), 'gat-gallery-2', 'Discover what our clients have to say about their experiences with us.'] : null,
            ['Terms and Conditions', route('terms'), 'gat-gallery-1', 'Review the terms and conditions that govern the use of our services.'],
        ]))],
    ];
    $logo = \App\Models\Media::forPath($site['logo'] ?? null);
    // the header is always on a dark background (the hero, or pine after scrolling / on light pages): the white logo
    $logoSrc = $logo ? $logo->url(min(480, max($logo->widths))) : asset('images/site/logo-white.webp').'?v='.@filemtime(public_path('images/site/logo-white.webp'));
    $solid = \Illuminate\Support\Facades\View::hasSection('solid_header');
    // dark_header: stays fixed over the page's photo hero but is pine from the start (About, Why Us, as on the source)
    $dark = $solid || \Illuminate\Support\Facades\View::hasSection('dark_header');
    $email = $site['email'] ?? '';
    $phone = $site['phone'] ?? '';
    $phoneDisplay = $site['phone_display'] ?: $phone;
@endphp
<header class="{{ $solid ? 'sticky' : 'fixed inset-x-0' }} top-0 z-40 transition-colors duration-300"
        x-data="{ mobile: false, menu: null, scrolled: {{ $dark ? 'true' : 'false' }}, shrink: false,
                  hover(name) { if (window.matchMedia('(hover: hover)').matches) this.menu = name } }"
        @keydown.escape="mobile = false; menu = null" @click.outside="menu = null"
        x-init="shrink = window.scrollY > 24{{ $dark ? '' : '; scrolled = shrink' }}" @scroll.window.passive="shrink = window.scrollY > 24{{ $dark ? '' : '; scrolled = shrink' }}"
        :class="scrolled || mobile ? 'bg-brand-pine/95 backdrop-blur shadow-lg' : 'bg-transparent'">
    <div class="flex items-center justify-between gap-4 px-4 text-white transition-[padding] duration-300 sm:px-6 lg:px-[4.7rem]" :class="shrink || mobile ? 'py-2.5' : 'py-4 lg:py-[0.94rem]'">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ $site['brand_name'] }}">
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="245" height="79" class="h-11 w-auto transition-[height] duration-300" :class="shrink ? 'lg:h-14' : 'lg:h-[4.94rem]'">
        </a>

        <nav class="hidden lg:flex items-center whitespace-nowrap font-sans text-base font-light uppercase xl:text-lg" aria-label="Main">
            <a href="{{ route('home') }}" class="px-3 py-2 hover:text-brand-clay xl:px-[0.94rem]" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            @foreach($menus as $key => [$label, $href, $cards])
                <div @mouseenter="hover('{{ $key }}')" @mouseleave="menu === '{{ $key }}' && (menu = null)">
                    <span class="inline-flex items-center" :class="menu === '{{ $key }}' && 'text-brand-clay'">
                        <a href="{{ $href }}" class="py-2 pl-3 pr-1 hover:text-brand-clay xl:pl-[0.94rem]">{{ $label }}</a>
                        <button type="button" class="py-2 pr-3 xl:pr-[0.94rem]" :aria-expanded="menu === '{{ $key }}'" aria-controls="mega-{{ $key }}" aria-label="Show the {{ $label }} menu"
                                @click="menu = menu === '{{ $key }}' ? null : '{{ $key }}'">
                            <span class="inline-flex transition" :class="menu === '{{ $key }}' && 'rotate-180'"><svg viewBox="0 0 10 6" class="h-1.5 w-2.5 fill-current" aria-hidden="true"><path d="M0 0h10L5 6z"/></svg></span>
                        </button>
                    </span>
                    <div id="mega-{{ $key }}" x-show="menu === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms
                         class="absolute inset-x-0 top-full whitespace-normal normal-case tracking-normal before:absolute before:inset-x-0 before:-top-4 before:h-4">
                        <div class="container-x">
                            <div class="grid gap-6 bg-white p-6 font-sans text-ink shadow-2xl {{ $key === 'destinations' ? 'grid-cols-[repeat(4,minmax(0,1fr))_minmax(0,1.3fr)]' : 'grid-cols-4' }}">
                                @foreach($cards as [$title, $url, $stem, $text])
                                    <a href="{{ $url }}" class="group block min-w-0" @click="menu = null">
                                        <span class="block aspect-[350/190] overflow-hidden bg-brand-mist">
                                            @if($p = $m($stem))<x-picture :path="$p" alt="" sizes="20rem" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif
                                        </span>
                                        <span class="mt-3 block font-display text-lg uppercase text-brand-pine group-hover:text-brand-copper">{{ $title }}</span>
                                        <span class="mt-1 block text-[0.82rem] leading-snug text-ink-soft">{{ $text }}</span>
                                    </a>
                                @endforeach
                                @if($key === 'destinations')
                                    <div class="-my-6 -mr-6 min-w-0 bg-brand-mist p-6">
                                        <p class="font-display text-lg uppercase text-brand-pine">All destinations</p>
                                        @foreach($regions as $r)
                                            <p class="mt-3 text-[0.7rem] font-bold uppercase tracking-wider text-brand-teal">{{ $r->name }}</p>
                                            <p class="mt-1 text-[0.85rem] leading-relaxed">
                                                @foreach($countries->filter(fn ($c) => ($regionOf[$c->slug] ?? null) === $r->slug) as $c)
                                                    <a href="{{ route('destinations.show', $c->slug) }}" class="hover:text-brand-copper" @click="menu = null">{{ $c->name }}</a>@if(! $loop->last)<span class="text-brand-clay" aria-hidden="true"> · </span>@endif
                                                @endforeach
                                            </p>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <a href="{{ route('faqs') }}" class="px-3 py-2 hover:text-brand-clay xl:px-[0.94rem]" @if(request()->routeIs('faqs')) aria-current="page" @endif>FAQs</a>
            <a href="{{ route('contact') }}" class="px-3 py-2 hover:text-brand-clay xl:px-[0.94rem]" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact Us</a>
        </nav>

        <button type="button" class="btn btn-outline-light btn-sm hidden min-w-[11rem] font-sans text-xl font-normal tracking-[0.03em] lg:inline-flex" @click="$store.modal.show()">Get Quote</button>

        <button type="button" class="lg:hidden flex shrink-0 items-center gap-2 border border-white py-1.5 pl-4 pr-3 font-display text-xs uppercase tracking-[0.14em]" :aria-expanded="mobile" aria-controls="mobile-menu" @click="mobile = !mobile">
            <span x-text="mobile ? 'Close' : 'Menu'">Menu</span>
            <x-icon name="menu" class="size-6" x-show="!mobile"/>
            <x-icon name="x" class="size-6" x-show="mobile" x-cloak/>
        </button>
    </div>

    {{-- Mobile menu (below lg): fills the screen under the bar and locks the page scroll. Quick actions on top, one
         accordion per menu (photo tiles + "View all"), simple links, contact details at the bottom. --}}
    <nav id="mobile-menu" class="lg:hidden bg-white text-brand-pine" x-show="mobile" x-cloak aria-label="Mobile"
         x-data="{ sec: 'destinations' }" x-effect="document.documentElement.classList.toggle('overflow-hidden', mobile)"
         x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="flex h-[calc(100svh-4rem)] flex-col overflow-y-auto overscroll-contain">
            <div class="container-x grid grid-cols-2 gap-2 border-b border-brand-mist py-3">
                <button type="button" class="btn btn-primary btn-sm" @click="mobile = false; $store.modal.show()">Get Quote</button>
                @if($phone)
                    <a class="btn btn-outline-blue btn-sm" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" class="size-3.5"/> Call Us</a>
                @else
                    <a class="btn btn-outline-blue btn-sm" href="{{ route('contact') }}">Contact Us</a>
                @endif
            </div>

            <div class="container-x py-1">
                <a class="flex items-center justify-between border-b border-brand-mist py-3.5 font-display uppercase" href="{{ route('home') }}">Home</a>
                @foreach($menus as $key => [$label, $href, $cards])
                    <div class="border-b border-brand-mist">
                        <button type="button" class="flex w-full items-center justify-between py-3.5 font-display uppercase" :class="sec === '{{ $key }}' && 'text-brand-teal'"
                                :aria-expanded="sec === '{{ $key }}'" aria-controls="m-{{ $key }}" @click="sec = sec === '{{ $key }}' ? null : '{{ $key }}'">
                            {{ $label }}
                            <span class="grid size-7 place-items-center bg-brand-frost transition" :class="sec === '{{ $key }}' && 'rotate-180'"><x-icon name="chevron-down" class="size-4"/></span>
                        </button>
                        <div id="m-{{ $key }}" x-show="sec === '{{ $key }}'" x-cloak class="pb-4">
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($cards as [$title, $url, $stem, $text])
                                    <a href="{{ $url }}" class="gat-tile h-28 bg-brand-mist" @click="mobile = false">
                                        @if($p = $m($stem))<x-picture :path="$p" alt="" sizes="50vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
                                        <span class="absolute inset-x-3 bottom-2.5 z-10 font-display text-[0.9rem] uppercase leading-tight">{{ $title }}</span>
                                    </a>
                                @endforeach
                            </div>
                            @if($key === 'destinations')
                                <ul class="mt-3 grid grid-cols-2 gap-x-4 text-[0.9rem]">
                                    @foreach($countries as $c)
                                        <li><a href="{{ route('destinations.show', $c->slug) }}" class="block py-1.5" @click="mobile = false">{{ $c->name }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                            <a href="{{ $href }}" class="mt-3 inline-flex items-center gap-1.5 text-[0.8rem] font-bold uppercase tracking-wider text-brand-teal" @click="mobile = false">View all {{ $label }} <x-icon name="arrow-right" class="size-3.5"/></a>
                        </div>
                    </div>
                @endforeach
                @foreach([['FAQs', route('faqs')], ['Contact Us', route('contact')], ['All Packages', route('packages.index')], ['Articles', route('blog.index')]] as [$t, $u])
                    <a class="flex items-center justify-between border-b border-brand-mist py-3.5 font-display uppercase" href="{{ $u }}" @click="mobile = false">{{ $t }}</a>
                @endforeach
            </div>

            <div class="mt-auto bg-brand-frost">
                <div class="container-x space-y-2 py-4 text-sm">
                    @if($phone)<a class="flex items-center gap-3 py-1 font-semibold" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" class="size-4 text-brand-teal"/>{{ $phoneDisplay }}</a>@endif
                    @if($email)<a class="flex items-center gap-3 py-1 font-semibold" href="mailto:{{ $email }}"><x-icon name="mail" class="size-4 text-brand-teal"/>{{ $email }}</a>@endif
                </div>
            </div>
        </div>
    </nav>
</header>
