{{-- Shared top of every page that belongs to one journal. $journal, $activeJournalTab --}}
@php
    $activeJournalTab = $activeJournalTab ?? '';
    $headingTag = $headingTag ?? 'h1';
    $journalTabs = [
        'about' => ['About', 'journal/', 'info-circle'],
        'current' => ['Current issue', 'current-issue/', 'journal-text'],
        'archive' => ['Archive', 'archives/', 'archive'],
        'editorial' => ['Editorial board', 'editorial-board/', 'people'],
        'indexing' => ['Indexing', 'indexings/', 'patch-check'],
        'certificates' => ['Certificates', 'certificates/', 'award'],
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
                    @if($hasIssn)<span><i class="bi bi-upc-scan" aria-hidden="true"></i> ISSN {{ $journal->issn }}</span>@endif
                    @if(!empty($journal->frequency))<span><i class="bi bi-calendar3" aria-hidden="true"></i> {{ $journal->frequency }}</span>@endif
                    @if(!empty($journal->format))<span><i class="bi bi-display" aria-hidden="true"></i> {{ $journal->format }}</span>@endif
                    @if(!empty($journal->language))<span><i class="bi bi-translate" aria-hidden="true"></i> {{ $journal->language }}</span>@endif
                </p>
            </div>
            <a class="dam-button" href="{{ url('manuscript') }}"><i class="bi bi-send" aria-hidden="true"></i> Submit to this journal</a>
        </div>
        <nav class="dam-tabs" aria-label="{{ $journal->j_name }} sections">
            @foreach($journalTabs as $tabKey => $tab)
                <a href="{{ url($tab[1] . $journal->slug) }}" @if($activeJournalTab === $tabKey) aria-current="page" @endif><i class="bi bi-{{ $tab[2] }}" aria-hidden="true"></i> {{ $tab[0] }}</a>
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
