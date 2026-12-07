{{-- The three glass trust badges under the survey hero and on package pages, as on goasiantours.com: "Trusted by 10,000+ Luxury
     Travelers", "Rated 4.9/5 on Google", "Tailored Luxury Since 2010" (copied from the source; CONTENT_TO_CONFIRM.md). The Google
     one follows Admin > Site settings (rating, on/off, and a link to the reviews when a URL is set). Vars: $class (optional). --}}
@php
    $on = ($site['google_rating_enabled'] ?? '0') === '1' && is_numeric($site['google_rating'] ?? null);
    $rating = $on ? rtrim(rtrim(number_format((float) $site['google_rating'], 1), '0'), '.') : null;
    $url = trim($site['google_reviews_url'] ?? '');
    $badge = 'flex min-h-[3.75rem] min-w-[13.9rem] items-center gap-3 rounded border border-white/40 bg-white/20 px-3 py-2 backdrop-blur-sm';
@endphp
<ul class="flex flex-wrap gap-4 text-left text-[0.6875rem] font-semibold leading-snug text-white {{ $class ?? '' }}" aria-label="Why travelers choose us">
    <li class="{{ $badge }}"><img src="{{ asset('images/site/trust-travelers.png') }}" alt="" width="95" height="43" class="h-auto w-[3.75rem]"><span>Trusted by <span class="text-[#fec42d]">10,000+</span><br>Luxury Travelers</span></li>
    @if($rating)
        <li>
            @if($url)<a href="{{ $url }}" target="_blank" rel="noopener" class="{{ $badge }} hover:bg-white/30">@else<span class="{{ $badge }}">@endif
                <img src="{{ asset('images/site/trust-google.png') }}" alt="" width="37" height="50" class="h-auto w-[1.6rem]"><span>Rated <span class="text-[#fec42d]">{{ $rating }}/5</span> on Google @if($url)<span class="sr-only">(opens in a new tab)</span>@endif</span>
            @if($url)</a>@else</span>@endif
        </li>
    @endif
    <li class="{{ $badge }}"><img src="{{ asset('images/site/trust-since.png') }}" alt="" width="60" height="33" class="h-auto w-[3.4rem]"><span>Tailored Luxury<br>Since <span class="text-[#fec42d]">2010</span></span></li>
</ul>
