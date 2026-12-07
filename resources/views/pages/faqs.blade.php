{{-- FAQs, laid out like goasiantours.com/frequently-asked-questions: intro, numbered questions in an accordion.
     Questions: Admin > FAQs ("Shows on" = General). --}}
@extends('layouts.inner', ['heroTitle' => 'Frequently Asked Questions', 'testimonialsOn' => false])

@section('main')
    @if($faqs->isEmpty())
        <p class="mt-8 text-ink-soft">Our FAQs are on their way. In the meantime, ask us anything and we will reply personally.</p>
    @else
        <div class="mt-8 divide-y divide-gray-200 border-y border-gray-200">
            @foreach($faqs as $faq)
                <details class="group" @if($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 text-[0.95rem] font-semibold text-ink">
                        <span>{{ $loop->iteration }}. {{ $faq->question }}</span>
                        <x-icon name="chevron-down" class="size-5 shrink-0 text-brand-teal transition-transform group-open:rotate-180"/>
                    </summary>
                    <div class="gat-prose pb-5 text-[0.95rem] text-ink-soft">{!! \App\Support\Html::clean(str_starts_with(trim($faq->answer), '<') ? $faq->answer : '<p>'.e($faq->answer).'</p>') !!}</div>
                </details>
            @endforeach
        </div>
    @endif
@endsection
