<div class="{{ !empty($articleCards) ? 'dam-cards' : 'dam-article-list' }}">
    @forelse ($articles as $article)
        @php
            $articleJournal = isset($journals) ? $journals->firstWhere('j_id', $article->j_id) : null;
            $articleAbstract = \App\Support\ScholarlyMetadata::text($article->abstract ?? '');
            $articleAbstract = !empty($articleCards) ? \Illuminate\Support\Str::words($articleAbstract, 18) : \Illuminate\Support\Str::limit($articleAbstract, 260);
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
            <p class="dam-card-meta">
                <strong>{{ $article->article_type ?: 'Research article' }}</strong>
                @if ($publishedDate)<time datetime="{{ $publishedDate }}">{{ strlen($publishedDate) === 10 ? date('j M Y', strtotime($publishedDate)) : $publishedDate }}</time>@endif
                @if ($article->page)<span>Pages {{ $article->page }}</span>@endif
            </p>
            <div>
                <h3><a href="{{ url('article/' . $article->slug) }}">{{ $article->name }}</a></h3>
                <p class="dam-card-authors">{!! \App\Support\ArticleAuthors::display($article->aname) !!}</p>
                @if ($articleAbstract !== '')<p class="dam-card-abstract">{{ $articleAbstract }}</p>@endif
                <p class="dam-card-source">
                    @if($articleJournal)<span>Published in <a href="{{ url('journal/' . $articleJournal->slug) }}">{{ $articleJournal->j_name }}</a></span>@endif
                    @if ($doiValue !== '')<span>DOI <a href="{{ $doiHref }}" target="_blank" rel="noopener noreferrer">{{ preg_replace('~^https?://(dx\.)?doi\.org/~i', '', $doiValue) }}</a></span>@endif
                </p>
            </div>
            <div class="dam-card-actions">
                <a href="{{ url('article/' . $article->slug) }}">Read article <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                @if ($article->file)<a href="{{ asset('assets/articles/' . $article->file) }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Download PDF</a>@endif
            </div>
        </article>
        @else
        <article class="dam-article">
            <div class="dam-article-meta">
                <strong>{{ $article->article_type ?: 'Research article' }}</strong>
                @if ($publishedDate)
                    <time datetime="{{ $publishedDate }}">{{ strlen($publishedDate) === 10 ? date('j F Y', strtotime($publishedDate)) : $publishedDate }}</time>
                @endif
                @if ($article->page)
                    <span>Pages {{ $article->page }}</span>
                @endif
            </div>
            <div>
                <h3><a href="{{ url('article/' . $article->slug) }}">{{ $article->name }}</a></h3>
                <p class="dam-article-authors">{!! \App\Support\ArticleAuthors::display($article->aname) !!}</p>
                @if ($articleJournal && empty($hideJournal))
                    <a class="dam-article-journal" href="{{ url('journal/' . $articleJournal->slug) }}">{{ $articleJournal->j_name }}</a>
                @endif
                @if ($articleAbstract !== '')
                    <p class="dam-article-abstract">{{ $articleAbstract }}</p>
                @endif
                <div class="dam-article-actions">
                    <a href="{{ url('article/' . $article->slug) }}">Read article</a>
                    @if ($article->file)
                        <a href="{{ asset('assets/articles/' . $article->file) }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Download PDF</a>
                    @endif
                    @if ($doiValue !== '')
                        <a class="dam-article-doi" href="{{ $doiHref }}" target="_blank" rel="noopener noreferrer">{{ preg_match('~^https?://~i', $doiValue) ? $doiValue : 'DOI ' . $doiValue }}</a>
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
