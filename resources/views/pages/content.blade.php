{{-- Content pages (Admin > Pages, template "content"), served at /{slug}: banner with the h1, the page text, then the packages
     the page lists (data.packages). --}}
@extends('layouts.inner', ['heroTitle' => $h1 ?? $page->title])

@section('main')
    <div class="gat-prose">{!! $content !!}</div>
    <p class="mt-10 text-center"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Quote</button></p>
@endsection

@section('after')
    @if($packages->isNotEmpty())
        <section class="gat-section-grey py-16" aria-labelledby="page-pkgs">
            <div class="container-x">
                @include('partials.gat.title', ['id' => 'page-pkgs', 'ornament' => 'diamond', 'title' => 'Featured Packages'])
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($packages as $p)<x-gat-package-card :package="$p"/>@endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
