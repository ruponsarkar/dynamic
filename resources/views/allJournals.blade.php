@extends('layouts.app')
@section('title', 'Our Journals | ' . config('brand.name'))
@section('description', 'Browse the complete ' . config('brand.full_name') . ' journal collection, current issues and archives.')
@section('content')
    @include('partials.page-head', ['heading' => 'Our journals', 'lead' => 'Explore our collection and find the right journal for your research.'])
    <div class="container dam-section">
        @include('partials.journal-catalogue')
    </div>
@endsection
