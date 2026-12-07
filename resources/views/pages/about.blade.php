{{-- About Us, laid out like goasiantours.com/about-us: survey hero, text + sidebar, testimonials, Contact Us Today.
     Text: Admin > Pages > About (copied from the source by `php artisan source:import`). --}}
@extends('layouts.inner')

@section('main')
    <h1 class="text-center text-3xl font-extrabold uppercase sm:text-4xl">About <span class="text-brand-copper">Us</span></h1>
    <div class="gat-prose mt-6">{!! $content !!}</div>
@endsection
