{{-- Terms and Conditions / Privacy Policy, laid out as on goasiantours.com (2026-12-07): photo hero with the title (60px) and the
     "Last Updated: ..." line taken from the top of the text, then the text across the full container (Satoshi 16px, bold
     24px headings, 20px numbered subsections). Text: Admin > Pages. --}}
@extends('layouts.app')

@php
    $legalBody = $content;
    $updated = null;
    if (preg_match('~^\s*<(h[2-6]|p)[^>]*>\s*(Last Updated[^<]*)</\1>~i', $legalBody, $um)) {
        $updated = trim(html_entity_decode($um[2]));
        $legalBody = substr($legalBody, strlen($um[0]));
    }
    // text left bare between two headings becomes a paragraph; numbered subsections ("2.1 How to Book") are 20px as on the source
    $legalBody = preg_replace_callback('~(</h[2-6]>)\s*((?:(?!<(?:h[1-6]|p|ul|ol|div|table|blockquote)\b).)+?)\s*(?=<(?:h[1-6]|p|ul|ol|div|table|blockquote)\b|$)~s',
        fn ($m) => trim(strip_tags($m[2])) === '' ? $m[0] : $m[1].'<p>'.trim($m[2]).'</p>', $legalBody);
    $legalBody = preg_replace('~<h([3-6])>(\s*\d+\.\d+)~', '<h$1 class="gat-legal-sub">$2', $legalBody);
    $legalHero = \App\Models\Media::byStem($page->key === 'privacy' ? 'gat-privacy-hero' : 'gat-terms-hero') ?? \App\Models\Media::byStem('gat-hero-1');
@endphp

@section('content')
    @include('partials.gat.page-hero', ['image' => $legalHero, 'title' => $page->title, 'text' => $updated, 'size' => 60])
    <section class="bg-white pb-20 pt-14 lg:pb-[6.6rem] lg:pt-[5.6rem]">
        <div class="container-x">
            <div class="gat-legal">{!! $legalBody !!}</div>
            <p class="mt-10 text-sm text-ink-soft">Version {{ \App\Models\Setting::get('terms_version', config('goasian.terms_version')) }}</p>
        </div>
    </section>
@endsection
@section('dark_header', '1')
