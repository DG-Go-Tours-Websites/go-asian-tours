@extends('layouts.app')

{{-- One region (East Asia, Southeast Asia, South Asia & the Himalayas): survey hero, its countries as tiles, its packages. --}}
@section('content')
@include('partials.gat.survey-hero', ['image' => $type->image, 'title' => $type->name.' Tours', 'text' => $type->summary])
@include('partials.gat.consult-strip')

@if($countries->isNotEmpty())
<section class="bg-white py-20 sm:py-24" aria-labelledby="countries-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'countries-title', 'title' => 'Countries in '.$type->name])
        <div class="mt-12 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($countries as $d)
                <a href="{{ route('destinations.show', $d->slug) }}" class="gat-tile h-72 bg-brand-pine">
                    @if($d->image)<x-picture :path="$d->image" alt="" sizes="(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw" class="h-full w-full object-cover"/>@endif
                    <span class="absolute bottom-6 left-6 z-10">
                        <span class="block font-display text-2xl uppercase">{{ $d->name }}</span>
                        <span class="mt-3 inline-flex items-center gap-2 border border-white px-5 py-1.5 font-display text-sm uppercase">Explore <x-icon name="arrow-right" class="size-4"/></span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="gat-section-grey py-20 sm:py-24" aria-labelledby="pk-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'pk-title', 'ornament' => 'diamond', 'title' => $type->name.' Packages'])
        @if($packages->isNotEmpty())
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($packages as $p)<x-gat-package-card :package="$p"/>@endforeach
            </div>
        @else
            <p class="mt-8 text-center"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Quote</button></p>
        @endif
    </div>
</section>

@include('partials.gat.offer-band')
@include('partials.gat.testimonials', ['testimonials' => $testimonials])
@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
