<div class="dam-catalogue">
    @forelse ($journals as $catalogueJournal)
        <article class="dam-journal">
            <a class="dam-journal-cover" href="{{ url('journal/' . $catalogueJournal->slug) }}" tabindex="-1" aria-hidden="true">@include('partials.journal-cover', ['coverJournal' => $catalogueJournal])</a>
            <div>
                <h2><a href="{{ url('journal/' . $catalogueJournal->slug) }}">{{ $catalogueJournal->j_name }}</a></h2>
                <p class="dam-journal-meta">
                    @if(preg_match('/\d/', (string) $catalogueJournal->issn))<span>ISSN {{ $catalogueJournal->issn }}</span>@endif
                    @if(!empty($catalogueJournal->frequency))<span>{{ $catalogueJournal->frequency }}</span>@endif
                </p>
                @if(!empty($catalogueJournal->subject))<p>{{ \Illuminate\Support\Str::words($catalogueJournal->subject, 30) }}</p>@endif
            </div>
            <nav aria-label="{{ $catalogueJournal->j_name }}">
                <a href="{{ url('journal/' . $catalogueJournal->slug) }}">About</a>
                <a href="{{ url('current-issue/' . $catalogueJournal->slug) }}">Current issue</a>
                <a href="{{ url('archives/' . $catalogueJournal->slug) }}">Archive</a>
                <a href="{{ url('editorial-board/' . $catalogueJournal->slug) }}">Editorial board</a>
                <a href="{{ url('indexings/' . $catalogueJournal->slug) }}">Indexing</a>
            </nav>
        </article>
    @empty
        <div class="dam-empty"><p>Our catalogue is being updated. Please check back soon, or <a href="{{ url('contact-us') }}">contact our editorial team</a>.</p></div>
    @endforelse
</div>
