@extends('layouts.app')

{{-- /travel-styles: "Unlock the Essence of Asia" (the source home page's theme cards), one tile per style. --}}
@section('content')
@include('partials.gat.survey-hero', ['image' => $styles->first()?->image, 'title' => 'Unlock the Essence of Asia',
    'text' => 'Choose how you like to travel and we will plan a private journey around it.'])
@include('partials.gat.consult-strip')

<section class="bg-white py-20 sm:py-24" aria-labelledby="styles-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'styles-title', 'ornament' => 'diamond', 'title' => 'All Our Travel Styles'])
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($styles as $s)
                <a href="{{ route('travel-styles.show', $s->slug) }}" class="group flex flex-col bg-brand-frost">
                    <div class="aspect-[4/5] overflow-hidden">@if($s->image)<x-picture :path="$s->image" alt="" sizes="(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"/>@endif</div>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="font-display text-lg uppercase">{{ $s->name }}</h3>
                        @if($s->summary)<p class="mt-2 flex-1 text-sm text-ink-soft">{{ $s->summary }}</p>@endif
                        <p class="mt-3 text-xs text-ink-soft">{{ $s->packages_count }} {{ \Illuminate\Support\Str::plural('package', $s->packages_count) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

@include('partials.gat.offer-band')
@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
