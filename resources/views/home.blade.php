@extends('layouts.app')
@section('title', config('brand.name') . ' | ' . config('brand.descriptor'))
@section('description', config('brand.full_name') . '. ' . config('brand.tagline') . '. Explore our journals, read recent research and submit your manuscript.')
@section('content')
@php
    [$taglineStart, $taglineEnd] = array_pad(array_map('trim', explode(',', config('brand.tagline'), 2)), 2, '');

    // Summarises the review process, author guidelines and payments pages: keep in step with them.
    $publishingSteps = [
        ['Prepare', 'Format your paper to the author guidelines, with a 150–250 word abstract and 4–6 keywords.', 'instructons-for-authors', 'Author guidelines'],
        ['Submit', 'Upload your manuscript online and choose the journal it belongs in. Submission is free.', 'manuscript', 'Submit manuscript'],
        ['Peer review', 'Expert reviewers assess the work double-blind, typically within 25 to 30 days.', 'review-process', 'Review process'],
        ['Acceptance', 'The publication fee is due only once your manuscript has been accepted.', 'processing-fee', 'Article processing charges'],
        ['Publication', 'You check the proof, then your article is published in an issue of the journal.', 'journals', 'Our journals'],
    ];
    $authorQuestions = [
        ['Does it cost anything to submit?', 'No. Submission is free of charge. A publication fee applies only after your manuscript has been accepted.', 'processing-fee', 'See the charges'],
        ['How long does peer review take?', 'Review typically takes 25 to 30 days. Length, clarity and the need for revisions can extend it.', 'review-process', 'Read about the review process'],
        ['Which kinds of article can I submit?', 'Research articles, review articles, short communications, case reports and letters to the editor.', 'instructons-for-authors', 'Read the author guidelines'],
        ['What file format should I use?', 'The submission form accepts PDF and DOCX files of up to 20 MB. Our guidelines ask for Microsoft Word.', 'submit-article', 'See how to submit'],
        ['Can I follow my manuscript’s progress?', 'Yes. Create an author account to see the status and recent history of each submission.', 'author/register', 'Create an author account'],
    ];
@endphp
<div class="dam-home">
    <section class="dam-hero">
        <div class="container">
            <div class="dam-hero-text">
                <h1>{{ $taglineStart }}@if($taglineEnd !== ''),<br>{{ $taglineEnd }}@endif</h1>
                <p>Discover our peer-reviewed journals, explore the latest research, and find the right home for your next manuscript.</p>
                <form class="dam-searchform" action="{{ route('article.search') }}" method="GET" role="search">
                    <input type="search" name="q" aria-label="Search our articles" placeholder="Search by title, author, keyword or DOI">
                    <button class="dam-button" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
                </form>
                <div class="dam-actions">
                    <a class="dam-textlink" href="{{ url('manuscript') }}">Submit manuscript <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    <a class="dam-textlink" href="{{ url('instructons-for-authors') }}">Author guidelines <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
            @if($journals->isNotEmpty())
                {{-- A shelf of the real journals: the first stands open, and pointing at a spine pulls that one out. --}}
                <div class="dam-bookshelf">
                    @foreach($journals->take(5) as $shelfJournal)
                        @php $spine = \App\Support\JournalCover::describe($shelfJournal); @endphp
                        <a class="dam-book dam-book-{{ $spine['art'] }}" href="{{ url('journal/' . $shelfJournal->slug) }}" aria-label="{{ $shelfJournal->j_name }}">
                            <span class="dam-book-spine" aria-hidden="true"><span>{{ $spine['name'] }}</span></span>
                            <span class="dam-book-front" aria-hidden="true">@include('partials.journal-cover', ['coverJournal' => $shelfJournal])</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="container dam-section dam-slider" data-slider id="journals" aria-labelledby="journal-heading">
        <div class="dam-section-head is-row">
            <div>
                <h2 id="journal-heading">Our journals</h2>
                <p>Each title has its own editorial board, current issue and archive.</p>
            </div>
            <div class="dam-shelf-tools">
                <a class="dam-textlink" href="{{ url('journals') }}">View the full collection <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                @include('partials.slider-controls')
            </div>
        </div>
        @if($journals->isNotEmpty())
            <ul class="dam-slides dam-shelf" tabindex="0" aria-labelledby="journal-heading">
                @foreach($journals as $listJournal)
                    <li>
                        <a class="dam-shelf-cover dam-tint-{{ \App\Support\JournalCover::describe($listJournal)['art'] }}" href="{{ url('journal/' . $listJournal->slug) }}" tabindex="-1" aria-hidden="true">
                            @include('partials.journal-cover', ['coverJournal' => $listJournal])
                        </a>
                        <div>
                            @if(!empty($listJournal->frequency))<p class="dam-shelf-meta">{{ $listJournal->frequency }}</p>@endif
                            <h3><a href="{{ url('journal/' . $listJournal->slug) }}">{{ $listJournal->j_name }}</a></h3>
                            @if(!empty($listJournal->subject))<p>{{ \Illuminate\Support\Str::words($listJournal->subject, 14) }}</p>@endif
                            <nav aria-label="{{ $listJournal->j_name }}">
                                <a href="{{ url('current-issue/' . $listJournal->slug) }}">Current issue</a>
                                <a href="{{ url('archives/' . $listJournal->slug) }}">Archive</a>
                            </nav>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <p>Our catalogue is being updated. Please check back soon, or <a class="dam-link" href="{{ url('contact-us') }}">contact our editorial team</a>.</p>
        @endif
    </section>

    <section class="dam-band" aria-labelledby="purpose-heading">
        <div class="container dam-section dam-purpose">
            <div class="dam-purpose-lead">
                @include('partials.brand-logo')
                <h2 id="purpose-heading">{{ $homeContent['home_purpose_heading'] }}</h2>
                <p>{{ $homeContent['home_purpose_intro'] }}</p>
            </div>
            <article>
                <p class="dam-purpose-label">Our mission</p>
                <h3>{{ $homeContent['home_mission_title'] }}</h3>
                <p>{!! nl2br(e($homeContent['home_mission_text'])) !!}</p>
            </article>
            <article>
                <p class="dam-purpose-label">Our vision</p>
                <h3>{{ $homeContent['home_vision_title'] }}</h3>
                <p>{!! nl2br(e($homeContent['home_vision_text'])) !!}</p>
            </article>
        </div>
    </section>

    <section class="container dam-section" aria-labelledby="research-heading">
        <div class="dam-section-head is-row">
            <div>
                <h2 id="research-heading">Latest articles</h2>
                <p>Recently published work from across our journals.</p>
            </div>
            <a class="dam-textlink" href="{{ route('article.search') }}">Search all articles <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
        @if($articles->isNotEmpty())
            @include('partials.articles', ['articleCards' => true])
        @else
            <p>New research will appear here as articles are published. <a class="dam-link" href="#journals">Explore our journals</a> in the meantime.</p>
        @endif
    </section>

    <section class="dam-band" aria-labelledby="path-heading">
        <div class="container dam-section">
            <div class="dam-section-head is-row">
                <div>
                    <h2 id="path-heading">From manuscript to publication</h2>
                    <p>What happens to your paper, and when.</p>
                </div>
            </div>
            <ol class="dam-steps">
                @foreach($publishingSteps as [$stepName, $stepText, $stepPath, $stepLink])
                    <li>
                        <h3>{{ $stepName }}</h3>
                        <p>{{ $stepText }}</p>
                        <a href="{{ url($stepPath) }}">{{ $stepLink }}</a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    @if($editors->isNotEmpty())
        <section class="container dam-section dam-aside-layout dam-slider" data-slider aria-labelledby="editor-heading">
            <div class="dam-section-head">
                <h2 id="editor-heading">Top editors</h2>
                <p>The scholars who guide our journals and their peer review.</p>
                <a class="dam-textlink" href="{{ url('join-editor') }}">Join as an editor <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                @include('partials.slider-controls')
            </div>
            <ul class="dam-slides dam-editor-slides" tabindex="0" aria-labelledby="editor-heading">
                @foreach($editors as $editor)
                    <li>
                        @include('partials.portrait', ['person' => $editor])
                        <h3>{{ $editor->name }}</h3>
                        @if($editorRole = $editor->designation ?: $editor->type)<p>{{ $editorRole }}</p>@endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if($indexings->isNotEmpty())
        <section class="dam-band" aria-labelledby="indexing-heading">
            <div class="container dam-section is-short dam-slider" data-slider>
                <div class="dam-section-head is-row">
                    <h2 id="indexing-heading">Indexing and abstracting</h2>
                    @include('partials.slider-controls')
                </div>
                @include('partials.indexing-grid', ['services' => $indexings, 'indexingSlider' => true])
            </div>
        </section>
    @endif

    <section class="container dam-section dam-aside-layout" aria-labelledby="questions-heading">
        <div class="dam-section-head">
            <h2 id="questions-heading">Questions from authors</h2>
            <p>Can’t find what you need? Our editorial team can help.</p>
            <a class="dam-textlink" href="{{ url('contact-us') }}">Contact the editorial team <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="dam-questions">
            @foreach($authorQuestions as [$question, $answer, $answerPath, $answerLink])
                <details @if($loop->first) open @endif>
                    <summary>{{ $question }}</summary>
                    <p>{{ $answer }} <a class="dam-link" href="{{ url($answerPath) }}">{{ $answerLink }}</a></p>
                </details>
            @endforeach
        </div>
    </section>

    <section class="dam-band dam-callout" aria-labelledby="join-heading">
        <div class="container dam-section">
            <div>
                <h2 id="join-heading">Be part of our research community</h2>
                <p>Publish with us, or help authors strengthen their work as a reviewer or editor.</p>
                <a class="dam-button" href="{{ url('manuscript') }}">Submit manuscript</a>
            </div>
            <div>
                <a href="{{ url('join-reviewer') }}"><strong>Join as a reviewer</strong><span>Support rigorous, constructive peer review.</span></a>
                <a href="{{ url('join-editor') }}"><strong>Join as an editor</strong><span>Bring your expertise to an editorial board.</span></a>
                <a href="{{ url('review-process') }}"><strong>Review process</strong><span>See what happens after you submit.</span></a>
                <a href="{{ config('brand.email') ? 'mailto:' . config('brand.email') . '?subject=Research%20updates' : url('contact-us') }}"><strong>Research updates</strong><span>Ask us for new articles and announcements.</span></a>
            </div>
        </div>
    </section>

    <section class="container dam-section is-short" aria-labelledby="figures-heading">
        <h2 class="visually-hidden" id="figures-heading">{{ config('brand.name') }} at a glance</h2>
        <dl class="dam-figures">
            <div><dt>{{ $countJournal == 1 ? 'Journal' : 'Journals' }}</dt><dd>{{ number_format($countJournal) }}</dd></div>
            <div><dt>{{ $countArticle == 1 ? 'Article' : 'Articles' }}</dt><dd>{{ number_format($countArticle) }}</dd></div>
            @if($countDownload > 0)<div><dt>{{ $countDownload == 1 ? 'Download' : 'Downloads' }}</dt><dd>{{ number_format($countDownload) }}</dd></div>@endif
            <div><dt>Typical review time</dt><dd>25–30 days</dd></div>
            <div><dt>Peer review</dt><dd>Double-blind</dd></div>
        </dl>
    </section>
</div>
@include('partials.slider-script')
@endsection
