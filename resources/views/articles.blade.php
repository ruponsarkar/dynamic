@extends('layouts.app')

@section('title', $journal->j_name . ' — ' . $volume->name . ', ' . $issue->name . ' (' . $volume->year . ')')

@section('content')
    @include('partials.journal-head', ['activeJournalTab' => $activeJournalTab ?? 'archive', 'headingTag' => 'p'])
    <div class="container dam-section dam-split">
        <div>
            <h1>{{ $volume->name }}, {{ $issue->name }} <small>{{ trim($issue->month . ' ' . $volume->year) }}</small></h1>
            @include('partials.articles', ['hideJournal' => true])
        </div>
        <aside>@include('partials.quicklinks1')</aside>
    </div>
@endsection
