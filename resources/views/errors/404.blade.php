@extends('layouts.app')

@section('title', 'Page not found | ' . config('brand.name'))
@section('meta_robots', 'noindex,follow')

@section('content')
    @include('partials.page-head', ['heading' => 'This page could not be found', 'lead' => 'It may have moved, or the address may be incomplete.'])
    <div class="container dam-section">
        <div class="dam-actions">
            <a class="dam-button" href="{{ route('article.search') }}"><i class="bi bi-search" aria-hidden="true"></i> Search articles</a>
            <a class="dam-button dam-button-line" href="{{ url('journals') }}"><i class="bi bi-journals" aria-hidden="true"></i> Browse journals</a>
        </div>
    </div>
@endsection
