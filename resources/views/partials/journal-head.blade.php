{{-- Shared top of every page that belongs to one journal. $journal, $activeJournalTab --}}
@php
    $activeJournalTab = $activeJournalTab ?? '';
    $headingTag = $headingTag ?? 'h1';
    $journalTabs = [
        'about' => ['About', 'journal/'],
        'current' => ['Current issue', 'current-issue/'],
        'archive' => ['Archive', 'archives/'],
        'editorial' => ['Editorial board', 'editorial-board/'],
        'indexing' => ['Indexing', 'indexings/'],
        'certificates' => ['Certificates', 'certificates/'],
    ];
    $hasIssn = preg_match('/\d/', (string) ($journal->issn ?? ''));
@endphp
<div class="dam-journalhead">
    <div class="container">
        <div class="dam-journalhead-main">
            <a class="dam-journalhead-cover" href="{{ url('journal/' . $journal->slug) }}" tabindex="-1" aria-hidden="true">@include('partials.journal-cover', ['coverJournal' => $journal])</a>
            <div>
                <{{ $headingTag }} class="dam-journalhead-title">{{ $journal->j_name }}</{{ $headingTag }}>
                <p>
                    @if($hasIssn)<span>ISSN {{ $journal->issn }}</span>@endif
                    @if(!empty($journal->frequency))<span>{{ $journal->frequency }}</span>@endif
                    @if(!empty($journal->format))<span>{{ $journal->format }}</span>@endif
                    @if(!empty($journal->language))<span>{{ $journal->language }}</span>@endif
                </p>
            </div>
            <a class="dam-button" href="{{ url('manuscript') }}">Submit to this journal</a>
        </div>
    </div>
</div>
<div class="dam-tabbar">
    <div class="container">
        <nav class="dam-tabs" aria-label="{{ $journal->j_name }} sections">
            @foreach($journalTabs as $tabKey => $tab)
                <a href="{{ url($tab[1] . $journal->slug) }}" @if($activeJournalTab === $tabKey) aria-current="page" @endif>{{ $tab[0] }}</a>
            @endforeach
        </nav>
    </div>
</div>
<script>
    (() => {
        const tabs = document.querySelector('.dam-tabs');
        const active = tabs.querySelector('[aria-current="page"]');
        if (active) tabs.scrollLeft = active.offsetLeft - tabs.offsetLeft - (tabs.clientWidth - active.offsetWidth) / 2;
    })();
</script>
