<div class="dam-catalogue">
    @forelse ($journals as $catalogueJournal)
        <article class="dam-journal">
            <a class="dam-journal-cover" href="{{ url('journal/' . $catalogueJournal->slug) }}" tabindex="-1" aria-hidden="true">@include('partials.journal-cover', ['coverJournal' => $catalogueJournal])</a>
            <div>
                <h2><a href="{{ url('journal/' . $catalogueJournal->slug) }}">{{ $catalogueJournal->j_name }}</a></h2>
                <p class="dam-journal-meta">
                    @if(preg_match('/\d/', (string) $catalogueJournal->issn))<span><i class="bi bi-upc-scan" aria-hidden="true"></i> ISSN {{ $catalogueJournal->issn }}</span>@endif
                    @if(!empty($catalogueJournal->frequency))<span><i class="bi bi-calendar3" aria-hidden="true"></i> {{ $catalogueJournal->frequency }}</span>@endif
                </p>
                @if(!empty($catalogueJournal->subject))<p>{{ \Illuminate\Support\Str::words($catalogueJournal->subject, 16) }}</p>@endif
                <nav aria-label="{{ $catalogueJournal->j_name }}">
                    <a href="{{ url('journal/' . $catalogueJournal->slug) }}"><i class="bi bi-info-circle" aria-hidden="true"></i> About</a>
                    <a href="{{ url('current-issue/' . $catalogueJournal->slug) }}"><i class="bi bi-journal-text" aria-hidden="true"></i> Current issue</a>
                    <a href="{{ url('archives/' . $catalogueJournal->slug) }}"><i class="bi bi-archive" aria-hidden="true"></i> Archive</a>
                </nav>
            </div>
        </article>
    @empty
        <div class="dam-empty"><p>Our catalogue is being updated. Please check back soon, or <a href="{{ url('contact-us') }}">contact our editorial team</a>.</p></div>
    @endforelse
</div>
