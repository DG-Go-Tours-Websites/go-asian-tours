@extends('layouts.app')

{{-- /packages: every published package, filtered by region (?type=) and country (?destination=). Survey hero, then a
     filter bar and the package cards in the goasiantours.com card style. --}}
@section('content')
@include('partials.gat.survey-hero', [
    'image' => $dest?->image ?? $type?->image,
    'title' => $dest ? $dest->name.' Tour Packages' : ($type ? $type->name.' Tour Packages' : 'Luxury Tour Packages Across Asia'),
    'text' => 'Private, tailor-made journeys designed around you: hand-picked hotels, expert local guides and seamless travel from the moment you arrive.',
])
@include('partials.gat.consult-strip')

<section class="gat-section-grey py-16 sm:py-20" aria-labelledby="list-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'list-title', 'ornament' => 'diamond', 'title' => 'Explore Our Packages'])

        <form method="get" action="{{ route('packages.index') }}" class="mx-auto mt-10 flex max-w-3xl flex-wrap items-end justify-center gap-3">
            <label class="flex min-w-[12rem] flex-1 flex-col text-sm font-bold">Region
                <select name="type" class="mt-1 border border-ink/20 bg-white px-3 py-2.5 font-normal" onchange="this.form.submit()">
                    <option value="">All regions</option>
                    @foreach($types as $t)<option value="{{ $t->slug }}" @selected($type?->id === $t->id)>{{ $t->name }}</option>@endforeach
                </select>
            </label>
            <label class="flex min-w-[12rem] flex-1 flex-col text-sm font-bold">Country
                <select name="destination" class="mt-1 border border-ink/20 bg-white px-3 py-2.5 font-normal" onchange="this.form.submit()">
                    <option value="">All countries</option>
                    @foreach($destinations as $d)<option value="{{ $d->slug }}" @selected($dest?->id === $d->id)>{{ $d->name }}</option>@endforeach
                </select>
            </label>
            <noscript><button class="btn btn-teal">Filter</button></noscript>
            @if($type || $dest)<a href="{{ route('packages.index') }}" class="btn btn-outline btn-sm">Clear</a>@endif
        </form>

        <p class="mt-8 text-center text-sm text-ink-soft" aria-live="polite">{{ $packages->count() }} {{ \Illuminate\Support\Str::plural('package', $packages->count()) }}</p>

        @if($packages->isNotEmpty())
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($packages as $p)<x-gat-package-card :package="$p"/>@endforeach
            </div>
        @else
            <p class="mx-auto mt-8 max-w-xl text-center text-ink-soft">No packages match this filter yet. Tell us where you would like to go and we will design a private journey around you.</p>
            <p class="mt-6 text-center"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Quote</button></p>
        @endif
    </div>
</section>

@include('partials.gat.offer-band')
@include('partials.gat.standard')
@include('partials.gat.testimonials', ['testimonials' => $testimonials])
@include('partials.gat.request-quote')
@endsection

@section('flush_footer', '1')
