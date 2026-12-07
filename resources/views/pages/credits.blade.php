@extends('layouts.app')

{{-- Photo credits from database/seed-images/credits.json. The design photos are the company's own goasiantours.com images;
     any openly licensed photo added later is listed with its photographer and licence. --}}
@section('content')
@include('partials.page-header', ['title' => 'Photo credits', 'crumbs' => [['Home', route('home')], ['Photo credits', null]]])
<div class="container-x py-12">
    <p class="max-w-2xl text-lg">The photographs on this site belong to {{ $site['brand_name'] }} unless they are listed below with another photographer and licence.</p>
    @php $others = collect($credits)->reject(fn ($c) => ($c['type'] ?? '') === 'owner'); @endphp
    @if($others->isNotEmpty())
        <ul class="mt-6 max-w-3xl space-y-3">
            @foreach($others as $c)
                <li class="card p-4">
                    <a class="font-bold underline" href="{{ $c['page'] }}" target="_blank" rel="noopener">{{ $c['title'] }}</a>
                    <span class="block text-ink-soft">By {{ $c['artist'] }} &middot; <a class="underline" href="{{ $c['license_url'] ?: $c['page'] }}" target="_blank" rel="noopener">{{ $c['license'] }}</a></span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
