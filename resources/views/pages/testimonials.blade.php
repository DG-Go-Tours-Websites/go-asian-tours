{{-- Testimonial, laid out as goasiantours.com/testimonial/ (2026-12-07): photo hero "Testimonial", "The GoAsianTours Difference"
     (four icons), every active review (Admin > Testimonials) in the reviews carousel, the GoAsianTours Standard, partners,
     the newsletter band and "Request a quote". --}}
@extends('layouts.app')

@section('content')
    @include('partials.gat.page-hero', ['image' => \App\Models\Media::byStem('gat-about-hero') ?? \App\Models\Media::byStem('gat-about-thumb'), 'title' => 'Testimonial', 'size' => 85])
    @include('partials.gat.what-you-get', ['getTitle' => 'The GoAsianTours Difference', 'getId' => 'difference-title', 'getBig' => true])
    @if($testimonials->isNotEmpty())
        @include('partials.gat.testimonials', ['testimonials' => $testimonials, 'limit' => 60])
    @else
        <section class="bg-white py-16 text-center"><div class="container-x max-w-xl">
            <p class="text-ink-soft">Traveler reviews are coming soon. In the meantime, ask us anything and we will reply personally.</p>
            <p class="mt-6"><button type="button" class="btn btn-primary" @click="$store.modal.show({form:'header_modal'})">Ask a question</button></p>
        </div></section>
    @endif
    @include('partials.gat.standard')
    @include('partials.gat.partners')
    @include('partials.gat.newsletter', ['newsletterPhoto' => 'gat-band-falls'])
    @include('partials.gat.request-quote')
@endsection
@section('flush_footer', '1')
@section('dark_header', '1')
