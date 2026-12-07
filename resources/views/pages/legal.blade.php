@extends('layouts.inner', ['testimonialsOn' => false, 'contactToday' => false])

@section('main')
    <div class="gat-prose">{!! $content !!}</div>
    <p class="mt-8 text-sm text-ink-soft">Version {{ \App\Models\Setting::get('terms_version', config('goasian.terms_version')) }}</p>
@endsection
