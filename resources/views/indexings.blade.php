@extends('layouts.app')

@section('title', 'Indexing | ' . $journal->j_name)

@section('content')
    @include('partials.journal-head', ['activeJournalTab' => 'indexing', 'headingTag' => 'p'])
    <div class="container dam-section dam-split">
        <div>
            <h1>Indexing and abstracting</h1>
            @if ($indexings->isNotEmpty())
                @include('partials.indexing-grid', ['services' => $indexings])
            @else
                <div class="dam-empty"><p>Indexing information will be added as services are confirmed.</p></div>
            @endif
        </div>
        <aside>@include('partials.quicklinks1')</aside>
    </div>
@endsection
