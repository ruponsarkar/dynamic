@extends('layouts.app')

@section('title', $data->meta_title ?: $data->page_title)
@section('description', \App\Support\ScholarlyMetadata::text($data->meta_description ?? ''))

@section('content')
    @php
        // Titles typed in all capitals in the admin panel are shown in sentence case.
        $pageHeading = mb_strtoupper($data->page_title) === $data->page_title
            ? \Illuminate\Support\Str::ucfirst(mb_strtolower($data->page_title))
            : $data->page_title;
    @endphp
    @include('partials.page-head', ['heading' => $pageHeading])
    <div class="container dam-section dam-split">
        <div class="dam-prose dam-prose-page">{!! $data->data !!}</div>
        <aside>@include('partials.quicklinks1')</aside>
    </div>
@endsection
