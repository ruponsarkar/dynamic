@extends('layouts.app')

@php
    $scholarly = \App\Support\ScholarlyMetadata::article($article, $journal, $volume, $issue, $article->publicationAuthors);
@endphp
@section('title', $article->name)
@section('description', \Illuminate\Support\Str::limit(\App\Support\ScholarlyMetadata::text($article->abstract), 200))
@section('meta_type', 'article')
@section('meta_image', empty($journal->photo) || in_array($journal->photo, config('brand.retired_covers', []), true) ? asset('assets/brand-share.png') : url('assets/journals/img/' . $journal->photo))
@section('meta_tags')
    @include('partials.scholarly-metadata')
@endsection

@section('content')
    @php
        $doiValue = preg_replace('~^doi:\s*~i', '', trim((string) $article->doi));
        $doiHref = preg_match('~^https?://~i', $doiValue) ? $doiValue : 'https://doi.org/' . ltrim($doiValue, '/');
    @endphp
    <article>
        <header class="dam-pagehead dam-articlehead">
            <div class="container">
                <p class="dam-crumb">
                    <a href="{{ url('journal/' . $journal->slug) }}"><i class="bi bi-journals" aria-hidden="true"></i> {{ $journal->j_name }}</a>
                    @if ($volume && $issue)
                        <a href="{{ url('archives/' . $journal->slug . '/' . $volume->slug . '/' . $issue->slug) }}?i={{ $issue->id }}&v={{ $volume->id }}">{{ $volume->name }}, {{ $issue->name }} ({{ $volume->year }})</a>
                    @endif
                </p>
                <h1>{{ $article->name }}</h1>
                <p class="dam-articlehead-authors">{!! \App\Support\ArticleAuthors::display($article->aname) !!}</p>
                @if (trim((string) $article->designation) !== '')
                    <p class="dam-articlehead-affiliations">{!! \App\Support\ArticleAuthors::display($article->designation) !!}</p>
                @endif
            </div>
        </header>
        <div class="container dam-section dam-split">
            <div>
                <section>
                    <h2><i class="bi bi-text-paragraph" aria-hidden="true"></i> Abstract</h2>
                    <div class="dam-prose dam-prose-serif">{!! $article->abstract !!}</div>
                </section>
                @if ($article->keywords)
                    <section>
                        <h2><i class="bi bi-tags" aria-hidden="true"></i> Keywords</h2>
                        <p class="dam-prose">{{ $article->keywords }}</p>
                    </section>
                @endif
            </div>
            <aside>
                @if ($article->file)
                    <a class="dam-button dam-button-block" href="{{ url('assets/articles/' . $article->file) }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Download PDF</a>
                @endif
                <dl class="dam-facts">
                    <div><dt><i class="bi bi-journal-bookmark" aria-hidden="true"></i> Article type</dt><dd>{{ $article->article_type ?: 'Research article' }}</dd></div>
                    @foreach (['received' => ['Received', 'inbox'], 'accepted' => ['Accepted', 'check-circle'], 'published_date' => ['Published', 'calendar3']] as $field => [$label, $icon])
                        @if ($displayDate = \App\Support\ScholarlyMetadata::date($article->$field))
                            <div><dt><i class="bi bi-{{ $icon }}" aria-hidden="true"></i> {{ $label }}</dt><dd>{{ strlen($displayDate) === 10 ? date('j F Y', strtotime($displayDate)) : $displayDate }}</dd></div>
                        @endif
                    @endforeach
                    @if ($article->page)<div><dt><i class="bi bi-files" aria-hidden="true"></i> Pages</dt><dd>{{ $article->page }}</dd></div>@endif
                    @if ($doiValue !== '')<div><dt><i class="bi bi-link-45deg" aria-hidden="true"></i> DOI</dt><dd><a href="{{ $doiHref }}" target="_blank" rel="noopener noreferrer">{{ $doiValue }}</a></dd></div>@endif
                    @if ($article->email)<div><dt><i class="bi bi-envelope" aria-hidden="true"></i> Correspondence</dt><dd><a href="mailto:{{ $article->email }}">{{ $article->email }}</a></dd></div>@endif
                    @if ($article->orcid_id)<div><dt><i class="bi bi-person-badge" aria-hidden="true"></i> ORCID iD</dt><dd>{{ $article->orcid_id }}</dd></div>@endif
                </dl>
                @include('partials.quicklinks1')
            </aside>
        </div>
    </article>
@endsection
