@extends('layouts.app')

@section('title', $journal->j_name)
@section('description', \Illuminate\Support\Str::limit(\App\Support\ScholarlyMetadata::text($journal->aim_and_scope ?? ''), 200))

@section('content')
    @php
        $journalFacts = array_filter([
            'Abbreviated key title' => $journal->abbr_title,
            'ISSN' => preg_match('/\d/', (string) $journal->issn) ? $journal->issn : null,
            'Frequency' => $journal->frequency,
            'Language' => $journal->language,
            'Format' => $journal->format,
            'Starting year' => $journal->starting_year ?? $journal->start_year ?? null,
            'Publisher' => $journal->publisher,
            'Origin' => $journal->country_of_origin,
        ]);
        $factIcons = [
            'Abbreviated key title' => 'type', 'ISSN' => 'upc-scan', 'Frequency' => 'calendar3', 'Language' => 'translate',
            'Format' => 'display', 'Starting year' => 'flag', 'Publisher' => 'building', 'Origin' => 'geo-alt',
        ];
    @endphp
    @include('partials.journal-head', ['activeJournalTab' => 'about'])
    <div class="container dam-section dam-split">
        <div>
            <section>
                <h2><i class="bi bi-bullseye" aria-hidden="true"></i> Aim and scope</h2>
                <div class="dam-prose">{!! $journal->aim_and_scope !!}</div>
            </section>
            @if (!empty($journal->subject))
                <section>
                    <h2><i class="bi bi-tags" aria-hidden="true"></i> Subjects</h2>
                    <p class="dam-prose">{{ $journal->subject }}</p>
                </section>
            @endif
            <section>
                <h2><i class="bi bi-newspaper" aria-hidden="true"></i> Recent articles</h2>
                @include('partials.articles', ['hideJournal' => true])
            </section>
            @if ($certificates->isNotEmpty())
                <section>
                    <h2><i class="bi bi-award" aria-hidden="true"></i> Certificates</h2>
                    @include('partials.certificate-grid')
                </section>
            @endif
        </div>
        <aside>
            <dl class="dam-facts">
                @foreach ($journalFacts as $factLabel => $factValue)
                    <div><dt><i class="bi bi-{{ $factIcons[$factLabel] }}" aria-hidden="true"></i> {{ $factLabel }}</dt><dd>{{ $factValue }}</dd></div>
                @endforeach
            </dl>
            @include('partials.quicklinks1')
        </aside>
    </div>
@endsection
