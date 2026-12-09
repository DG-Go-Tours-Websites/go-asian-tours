{{-- Article, laid out like the goasiantours.com articles: a 390px band with the cover photo under a pine shade and the title
     (50px Mansory, white, centred) below the fixed pine header, then the text across the full container with the photos in
     it (800px wide), then the footer. Posts: Admin > Posts (copied by `php artisan source:import`). --}}
@extends('layouts.app')
@section('dark_header', '1')

@section('content')
@php
    $cover = $post->image ? \App\Models\Media::forPath($post->image) : null;
    // the copied text sometimes repeats the title as its first heading
    $t = preg_replace('/[^a-z]/', '', strtolower($post->title));
    $body = preg_replace_callback('~^\s*<h[1-3]>(.*?)</h[1-3]>~s', fn ($m) => preg_replace('/[^a-z]/', '', strtolower(strip_tags($m[1]))) === $t ? '' : $m[0], (string) $post->body);
@endphp
@if($cover)
    @push('head')
        <link rel="preload" as="image" href="{{ $cover->url(1280) }}" imagesrcset="{{ $cover->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
<section class="relative isolate flex min-h-[20rem] items-center overflow-hidden pb-[3.75rem] pt-32 text-center text-white lg:h-[24.375rem] lg:pt-[7.5rem]" aria-labelledby="post-title">
    @if($cover)<x-picture :path="$cover->path" alt="" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-pine/50" aria-hidden="true"></div>
    <div class="container-x w-full">
        <h1 id="post-title" class="mx-auto max-w-[44.375rem] font-display text-[2.25rem] font-normal normal-case leading-none text-white sm:text-[2.75rem] lg:text-[3.125rem]">{{ $post->title }}</h1>
    </div>
</section>
<article class="bg-white">
    <div class="container-x py-[3.75rem] lg:px-[3.375rem]">
        <div class="gat-article">{!! $body !!}</div>
    </div>
</article>
@endsection
