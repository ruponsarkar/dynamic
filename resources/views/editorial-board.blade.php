@extends('layouts.app')

@section('title', 'Editorial Board | ' . $journal->j_name)

@section('content')
    @include('partials.journal-head', ['activeJournalTab' => 'editorial', 'headingTag' => 'p'])
    <div class="container dam-section dam-split">
        <div>
            <h1>Editorial board</h1>
            @if (count($editors))
                <div class="dam-board">
                    @foreach ($editors as $editor)
                        <article>
                            @include('partials.portrait', ['person' => $editor])
                            <div>
                                @if ($editor->type)<p class="dam-board-role">{{ $editor->type }} editor</p>@endif
                                <h2>{{ $editor->name }}</h2>
                                @if ($editor->university)<p>{{ $editor->university }}</p>@endif
                                @if ($editor->details)<p>{{ $editor->details }}</p>@endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="dam-empty"><p>Editorial appointments are being updated. Please check back soon.</p></div>
            @endif
        </div>
        <aside>@include('partials.quicklinks1')</aside>
    </div>
@endsection
