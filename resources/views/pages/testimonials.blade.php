{{-- Testimonials: every active review (Admin > Testimonials). The imported reviews stay switched off until confirmed. --}}
@extends('layouts.inner', ['heroTitle' => 'Our Travelers Say It Best', 'testimonialsOn' => false])

@section('after')
    @if($testimonials->isNotEmpty())
        @include('partials.gat.testimonials', ['testimonials' => $testimonials, 'limit' => 60])
    @else
        <section class="bg-white py-16 text-center"><div class="container-x max-w-xl">
            <p class="text-ink-soft">Traveler reviews are coming soon. In the meantime, ask us anything and we will reply personally.</p>
            <p class="mt-6"><button type="button" class="btn btn-primary" @click="$store.modal.show({form:'header_modal'})">Ask a question</button></p>
        </div></section>
    @endif
@endsection
