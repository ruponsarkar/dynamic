@extends('layouts.app')
@section('title', config('brand.name') . ' | ' . config('brand.descriptor'))
@section('description', config('brand.full_name') . '. ' . config('brand.tagline') . '. Explore our journals, read recent research and submit your manuscript.')
@section('content')
@php
    [$taglineStart, $taglineEnd] = array_pad(array_map('trim', explode(',', config('brand.tagline'), 2)), 2, '');
@endphp
<div class="dam-home">
    <section class="dam-hero">
        <div class="container">
            <h1>{{ $taglineStart }}@if($taglineEnd !== ''),<br>{{ $taglineEnd }}@endif</h1>
            <p>Discover our peer-reviewed journals, explore the latest research, and find the right home for your next manuscript.</p>
            <div class="dam-actions">
                <a class="dam-button" href="{{ url('manuscript') }}"><i class="bi bi-send" aria-hidden="true"></i> Submit manuscript</a>
                <a class="dam-button dam-button-ghost" href="{{ url('instructons-for-authors') }}"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> Author guidelines</a>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="dam-finder">
            <form action="{{ route('article.search') }}" method="GET" role="search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" name="q" aria-label="Search our articles" placeholder="Search by title, author, keyword or DOI">
                <button class="dam-button" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
            </form>
            <dl>
                <div><dt><i class="bi bi-journals" aria-hidden="true"></i> {{ $countJournal == 1 ? 'Journal' : 'Journals' }}</dt><dd>{{ number_format($countJournal) }}</dd></div>
                <div><dt><i class="bi bi-file-earmark-text" aria-hidden="true"></i> {{ $countArticle == 1 ? 'Article' : 'Articles' }}</dt><dd>{{ number_format($countArticle) }}</dd></div>
                @if($countDownload > 0)<div><dt><i class="bi bi-download" aria-hidden="true"></i> {{ $countDownload == 1 ? 'Download' : 'Downloads' }}</dt><dd>{{ number_format($countDownload) }}</dd></div>@endif
            </dl>
        </div>
    </div>

    <section class="container dam-section" id="journals" aria-labelledby="journal-heading">
        <div class="dam-section-head is-centred">
            <h2 id="journal-heading"><i class="bi bi-journals" aria-hidden="true"></i> Our journals</h2>
            <a class="dam-link" href="{{ url('journals') }}"><i class="bi bi-grid" aria-hidden="true"></i> View the full collection</a>
        </div>
        @if($journals->isNotEmpty())
            <div class="dam-shelf">
                @foreach($journals as $listJournal)
                    <article>
                        <a href="{{ url('journal/' . $listJournal->slug) }}" tabindex="-1" aria-hidden="true">
                            @include('partials.journal-cover', ['coverJournal' => $listJournal])
                        </a>
                        <h3><a href="{{ url('journal/' . $listJournal->slug) }}">{{ $listJournal->j_name }}</a></h3>
                        <nav aria-label="{{ $listJournal->j_name }}">
                            <a href="{{ url('current-issue/' . $listJournal->slug) }}"><i class="bi bi-journal-text" aria-hidden="true"></i> Current issue</a>
                            <a href="{{ url('archives/' . $listJournal->slug) }}"><i class="bi bi-archive" aria-hidden="true"></i> Archive</a>
                        </nav>
                    </article>
                @endforeach
            </div>
        @else
            <p>Our catalogue is being updated. Please check back soon, or <a class="dam-link" href="{{ url('contact-us') }}">contact our editorial team</a>.</p>
        @endif
    </section>

    <section class="dam-band" aria-labelledby="purpose-heading">
        <div class="container dam-section"><div class="dam-purpose">
            <div>
                @include('partials.brand-logo')
                <h2 id="purpose-heading">{{ $homeContent['home_purpose_heading'] }}</h2>
                <p>{{ $homeContent['home_purpose_intro'] }}</p>
            </div>
            <div>
                <article>
                    <p class="dam-purpose-label"><i class="bi bi-bullseye" aria-hidden="true"></i> Our mission</p>
                    <div>
                        <h3>{{ $homeContent['home_mission_title'] }}</h3>
                        <p>{!! nl2br(e($homeContent['home_mission_text'])) !!}</p>
                    </div>
                </article>
                <article>
                    <p class="dam-purpose-label"><i class="bi bi-eye" aria-hidden="true"></i> Our vision</p>
                    <div>
                        <h3>{{ $homeContent['home_vision_title'] }}</h3>
                        <p>{!! nl2br(e($homeContent['home_vision_text'])) !!}</p>
                    </div>
                </article>
            </div>
        </div></div>
    </section>

    <section aria-labelledby="research-heading">
        <div class="container dam-section">
            <div class="dam-section-head">
                <div>
                    <h2 id="research-heading"><i class="bi bi-newspaper" aria-hidden="true"></i> Latest articles</h2>
                    <p>Recently published work from across our journals.</p>
                </div>
                <a class="dam-link" href="{{ route('article.search') }}"><i class="bi bi-search" aria-hidden="true"></i> Search all articles</a>
            </div>
            @if($articles->isNotEmpty())
                @include('partials.articles', ['articleCards' => true])
            @else
                <p>New research will appear here as articles are published. <a class="dam-link" href="#journals">Explore our journals</a> in the meantime.</p>
            @endif
        </div>
    </section>

    @if($editors->isNotEmpty())
        <section class="dam-band" aria-labelledby="editor-heading">
            <div class="container dam-section dam-slider" data-slider>
                <div class="dam-slider-head">
                    <h2 id="editor-heading"><i class="bi bi-people" aria-hidden="true"></i> Top editors</h2>
                    <a class="dam-link" href="{{ url('join-editor') }}"><i class="bi bi-person-plus" aria-hidden="true"></i> Join as an editor</a>
                    @include('partials.slider-controls')
                </div>
                <ul class="dam-slides dam-editor-slides" tabindex="0" aria-labelledby="editor-heading">
                    @foreach($editors as $editor)
                        <li>
                            @include('partials.portrait', ['person' => $editor])
                            <div>
                                <h3>{{ $editor->name }}</h3>
                                @if($editorRole = $editor->designation ?: $editor->type)<p>{{ $editorRole }}</p>@endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if($indexings->isNotEmpty())
        <section aria-labelledby="indexing-heading">
            <div class="container dam-section">
                <div class="dam-slider" data-slider>
                    <div class="dam-slider-head">
                        <h2 id="indexing-heading"><i class="bi bi-patch-check" aria-hidden="true"></i> Indexing and abstracting</h2>
                        @include('partials.slider-controls')
                    </div>
                    @include('partials.indexing-grid', ['services' => $indexings, 'indexingSlider' => true])
                </div>
            </div>
        </section>
    @endif

    <section class="dam-band" aria-labelledby="join-heading">
        <div class="container dam-section dam-callout">
            <div>
                <h2 id="join-heading"><i class="bi bi-globe2" aria-hidden="true"></i> Be part of our research community</h2>
                <p>Publish with us, or help authors strengthen their work as a reviewer or editor.</p>
                <a class="dam-button dam-button-gold" href="{{ url('manuscript') }}"><i class="bi bi-send" aria-hidden="true"></i> Submit manuscript</a>
            </div>
            <div>
                <a href="{{ url('join-reviewer') }}"><strong><i class="bi bi-clipboard-check" aria-hidden="true"></i> Join as a reviewer</strong>Support rigorous, constructive peer review.</a>
                <a href="{{ url('join-editor') }}"><strong><i class="bi bi-person-plus" aria-hidden="true"></i> Join as an editor</strong>Bring your expertise to an editorial board.</a>
                <a href="{{ url('review-process') }}"><strong><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Review process</strong>See what happens after you submit.</a>
                <a href="{{ config('brand.email') ? 'mailto:' . config('brand.email') . '?subject=Research%20updates' : url('contact-us') }}"><strong><i class="bi bi-envelope-paper" aria-hidden="true"></i> Research updates</strong>Ask us for new articles and announcements.</a>
            </div>
        </div>
    </section>
</div>
@include('partials.slider-script')
@endsection
