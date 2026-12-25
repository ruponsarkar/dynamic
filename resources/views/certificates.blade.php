@extends('layouts.app')

@section('title', 'Certificates | ' . $journal->j_name)

@section('content')
    @include('partials.journal-head', ['activeJournalTab' => 'certificates', 'headingTag' => 'p'])
    <div class="container dam-section dam-split">
        <div>
            <h1>Certificates</h1>
            @if ($certificates->isNotEmpty())
                @include('partials.certificate-grid')
            @else
                <div class="dam-empty"><p>No certificates are available for this journal yet.</p></div>
            @endif
        </div>
        <aside>@include('partials.quicklinks1')</aside>
    </div>
@endsection
