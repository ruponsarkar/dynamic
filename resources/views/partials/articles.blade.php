<div class="{{ !empty($articleCards) ? 'dam-cards' : 'dam-article-list' }}">
    @forelse ($articles as $article)
        @php
            $articleJournal = isset($journals) ? $journals->firstWhere('j_id', $article->j_id) : null;
            $articleAbstract = \Illuminate\Support\Str::limit(\App\Support\ScholarlyMetadata::text($article->abstract ?? ''), 260);
            $publishedDate = \App\Support\ScholarlyMetadata::date($article->published_date ?? '');
            $doiValue = trim((string) ($article->doi ?? ''));
            $doiHref = trim((string) ($article->doi_link ?? ''));
            $doiHrefIsSafe = filter_var($doiHref, FILTER_VALIDATE_URL)
                && in_array(strtolower(parse_url($doiHref, PHP_URL_SCHEME) ?: ''), ['http', 'https'], true);
            if (!$doiHrefIsSafe && $doiValue !== '') {
                $doiValue = preg_replace('~^doi:\s*~i', '', $doiValue);
                $doiHref = preg_match('~^https?://~i', $doiValue) ? $doiValue : 'https://doi.org/' . ltrim($doiValue, '/');
            }
        @endphp
        @if(!empty($articleCards))
        <article class="dam-card">
            @if($articleJournal)
                <a class="dam-card-journal" href="{{ url('journal/' . $articleJournal->slug) }}">
                    @include('partials.journal-cover', ['coverJournal' => $articleJournal])
                    <span><small>Published in</small>{{ $articleJournal->j_name }}</span>
                </a>
            @endif
            <div class="dam-card-body">
                <p class="dam-card-meta">
                    <strong><i class="bi bi-journal-bookmark" aria-hidden="true"></i> {{ $article->article_type ?: 'Research article' }}</strong>
                    @if ($publishedDate)<time datetime="{{ $publishedDate }}"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ strlen($publishedDate) === 10 ? date('j M Y', strtotime($publishedDate)) : $publishedDate }}</time>@endif
                </p>
                <h3><a href="{{ url('article/' . $article->slug) }}">{{ $article->name }}</a></h3>
                <p class="dam-card-authors"><i class="bi bi-people" aria-hidden="true"></i><span>{!! \App\Support\ArticleAuthors::display($article->aname) !!}</span></p>
                @if ($articleAbstract !== '')<p class="dam-card-abstract">{{ $articleAbstract }}</p>@endif
                @if ($doiValue !== '' || $article->page)
                    <dl>
                        @if ($doiValue !== '')<div><dt><i class="bi bi-link-45deg" aria-hidden="true"></i> DOI</dt><dd><a href="{{ $doiHref }}" target="_blank" rel="noopener noreferrer">{{ preg_replace('~^https?://(dx\.)?doi\.org/~i', '', $doiValue) }}</a></dd></div>@endif
                        @if ($article->page)<div><dt><i class="bi bi-files" aria-hidden="true"></i> Pages</dt><dd>{{ $article->page }}</dd></div>@endif
                    </dl>
                @endif
            </div>
            <div class="dam-card-actions">
                <a href="{{ url('article/' . $article->slug) }}">Read article <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                @if ($article->file)<a href="{{ asset('assets/articles/' . $article->file) }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Download PDF</a>@endif
            </div>
        </article>
        @else
        <article class="dam-article">
            <div class="dam-article-meta">
                <strong><i class="bi bi-journal-bookmark" aria-hidden="true"></i> {{ $article->article_type ?: 'Research article' }}</strong>
                @if ($publishedDate)
                    <time datetime="{{ $publishedDate }}"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ strlen($publishedDate) === 10 ? date('j F Y', strtotime($publishedDate)) : $publishedDate }}</time>
                @endif
                @if ($article->page)
                    <span><i class="bi bi-files" aria-hidden="true"></i> Pages {{ $article->page }}</span>
                @endif
            </div>
            <div>
                <h3><a href="{{ url('article/' . $article->slug) }}">{{ $article->name }}</a></h3>
                <p class="dam-article-authors"><i class="bi bi-people" aria-hidden="true"></i> {!! \App\Support\ArticleAuthors::display($article->aname) !!}</p>
                @if ($articleJournal && empty($hideJournal))
                    <a class="dam-article-journal" href="{{ url('journal/' . $articleJournal->slug) }}">{{ $articleJournal->j_name }}</a>
                @endif
                @if ($articleAbstract !== '')
                    <p class="dam-article-abstract">{{ $articleAbstract }}</p>
                @endif
                <div class="dam-article-actions">
                    <a href="{{ url('article/' . $article->slug) }}"><i class="bi bi-book" aria-hidden="true"></i> Read article</a>
                    @if ($article->file)
                        <a href="{{ asset('assets/articles/' . $article->file) }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Download PDF</a>
                    @endif
                    @if ($doiValue !== '')
                        <a class="dam-article-doi" href="{{ $doiHref }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-link-45deg" aria-hidden="true"></i> {{ preg_match('~^https?://~i', $doiValue) ? $doiValue : 'DOI ' . $doiValue }}</a>
                    @endif
                </div>
            </div>
        </article>
        @endif
    @empty
        <div class="dam-empty">
            <strong>No articles are available here yet.</strong>
            <span>Check back soon for newly published research.</span>
        </div>
    @endforelse
</div>
