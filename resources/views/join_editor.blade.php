@extends('layouts.app')

@section('title', 'Join as an Editor')

@section('content')
    @include('partials.join-form', [
        'heading' => 'Join as an editor',
        'lead' => 'Apply to become an editorial board member and help guide our journals.',
        'formAction' => 'submit_editor',
    ])
@endsection
