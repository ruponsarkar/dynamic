@extends('layouts.app')

@section('title', 'Join as a Reviewer')

@section('content')
    @include('partials.join-form', [
        'heading' => 'Join as a reviewer',
        'lead' => 'Apply to support rigorous, constructive peer review across our journals.',
        'formAction' => 'submit_reviewer',
    ])
@endsection
