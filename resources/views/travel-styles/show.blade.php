@extends('layouts.app')

{{-- One travel style: survey hero, what to expect, its packages, other styles, testimonials and FAQs (own ones only). --}}
@php $expect = $style->points(); @endphp
@section('content')
@include('partials.gat.survey-hero', ['image' => $style->image, 'title' => $style->name, 'text' => $style->summary])
@include('partials.gat.consult-strip')

@if($style->description || $expect)
<section class="bg-white py-20 sm:py-24" aria-labelledby="about-title">
    <div class="container-x max-w-3xl text-center">
        @include('partials.gat.title', ['id' => 'about-title', 'title' => $style->name.' in Asia'])
        @if($style->description)<div class="prose-ggt mt-8 text-left">{!! $style->description !!}</div>@endif
        @if($expect)
            <ul class="mt-8 flex flex-wrap justify-center gap-2">
                @foreach($expect as $e)<li class="border border-brand-copper/40 px-4 py-2 text-sm">{{ $e }}</li>@endforeach
            </ul>
        @endif
    </div>
</section>
@endif

<section class="gat-section-grey py-20 sm:py-24" aria-labelledby="pk-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'pk-title', 'ornament' => 'diamond', 'title' => $style->name.' Packages'])
        @if($packages->isNotEmpty())
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($packages as $p)<x-gat-package-card :package="$p"/>@endforeach
            </div>
        @else
            <p class="mt-8 text-center"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Quote</button></p>
        @endif
    </div>
</section>

@if($others->isNotEmpty())
<section class="bg-white py-20 sm:py-24" aria-labelledby="others-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'others-title', 'title' => 'Other Ways to See Asia'])
        <div class="mt-12 grid grid-cols-2 gap-2 lg:grid-cols-4">
            @foreach($others->take(8) as $s)
                <a href="{{ route('travel-styles.show', $s->slug) }}" class="gat-tile h-56 bg-brand-pine">
                    @if($s->image)<x-picture :path="$s->image" alt="" sizes="(min-width: 1024px) 25vw, 50vw" class="h-full w-full object-cover"/>@endif
                    <span class="absolute bottom-4 left-4 z-10 font-display text-lg uppercase">{{ $s->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.gat.testimonials', ['testimonials' => $testimonials])
@if($ownFaqs && $faqs->isNotEmpty())
<section class="gat-section-grey py-20" aria-labelledby="faq-title">
    <div class="container-x max-w-3xl">
        @include('partials.gat.title', ['id' => 'faq-title', 'title' => 'Questions about '.$style->name])
        <div class="mt-10 space-y-3">@foreach($faqs as $f)<x-faq-item :question="$f->question">{!! $f->answer !!}</x-faq-item>@endforeach</div>
    </div>
</section>
@endif
@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
