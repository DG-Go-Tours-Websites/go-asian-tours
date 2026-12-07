{{-- About Us, copied from goasiantours.com/about-us/: Bespoke Journeys, Our Story, What Sets Us Apart (Admin > Pages > About),
     then the GoAsianTours Standard and partners. --}}
@extends('layouts.inner', ['heroImage' => \App\Models\Media::byStem('gat-about-thumb')?->path])

@section('main')
    <div class="gat-prose">{!! $content !!}</div>
    <p class="mt-10 text-center"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Quote</button></p>
@endsection

@section('after')
    @include('partials.gat.standard')
    @include('partials.gat.partners')
@endsection
