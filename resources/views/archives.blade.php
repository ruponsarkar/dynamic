@extends('layouts.app')

@section('title', 'Journal archive | ' . $journal->j_name)

@section('content')
    @include('partials.journal-head', ['activeJournalTab' => 'archive', 'headingTag' => 'p'])
    <div class="container dam-section dam-split">
        <div>
            <h1>Archive</h1>
            @forelse ($data as $year => $issues)
                <section class="dam-volume">
                    <h2>{{ $year }} <small>{{ $issues->pluck('volume_name')->unique()->implode(', ') }}</small></h2>
                    <div class="dam-issues">
                        @foreach ($issues as $issue)
                            <a href="{{ url('archives/' . $journal->slug . '/' . $issue->volume_slug . '/' . $issue->slug) }}?i={{ $issue->id }}&v={{ $issue->v_id }}">
                                <strong><i class="bi bi-journal-text" aria-hidden="true"></i> {{ $issue->name }}</strong>
                                <span>{{ $issue->volume_name }}@if (!empty($issue->month)), {{ $issue->month }}@endif</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="dam-empty"><p>No issues have been archived yet. Published issues will appear here.</p></div>
            @endforelse
        </div>
        <aside>@include('partials.quicklinks1')</aside>
    </div>
@endsection
