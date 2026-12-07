{{-- FAQs, laid out as goasiantours.com/faqs/ (2026-12-07): cherry-blossom photo hero, the questions as white cards on a grey band
     (circled arrow; the first one open), then the newsletter band, reviews and "Our Articles".
     Questions: Admin > FAQs ("Shows on" = General). --}}
@extends('layouts.app')

@section('content')
    @include('partials.gat.page-hero', ['image' => \App\Models\Media::byStem('gat-faq-hero') ?? \App\Models\Media::byStem('gat-hero-1'), 'title' => 'Frequently Asked Questions', 'size' => 70])

    <section class="gat-section-grey py-14 lg:pb-[6.25rem] lg:pt-[4.4rem]" aria-label="Questions and answers">
        <div class="container-x">
            @if($faqs->isEmpty())
                <p class="text-center text-ink-soft">Our FAQs are on their way. In the meantime, ask us anything and we will reply personally.</p>
            @else
                <div class="space-y-3.5">
                    @foreach($faqs as $faq)
                        <details class="group bg-[#fcfcfc]" @if($loop->first) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 px-5 py-6 text-lg font-medium leading-tight text-brand-pine-dark sm:px-[2.375rem] lg:text-[1.375rem] [&::-webkit-details-marker]:hidden">
                                <span>{{ $faq->question }}</span>
                                <svg class="size-5 shrink-0 text-ink transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><circle cx="10" cy="10" r="8.6"/><path d="M10 5.5v9M6.5 11l3.5 3.5 3.5-3.5"/></svg>
                            </summary>
                            <div class="px-5 pb-7 text-lg leading-[1.25] sm:px-[2.375rem] lg:text-xl [&_a]:text-brand-teal [&_a]:underline [&_p+p]:mt-4 [&_strong]:font-bold [&_ul]:list-disc [&_ul]:pl-5">{!! \App\Support\Html::clean(str_starts_with(trim($faq->answer), '<') ? $faq->answer : '<p>'.e($faq->answer).'</p>') !!}</div>
                        </details>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @include('partials.gat.newsletter', ['newsletterPhoto' => 'gat-band-falls'])
    @include('partials.gat.testimonials', ['testimonials' => $testimonials])
    @include('partials.gat.articles', ['posts' => $posts])
@endsection
@section('dark_header', '1')
