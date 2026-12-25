@extends('layouts.app')

@section('title', 'Search Articles')

@section('content')
    <div class="dam-pagehead">
        <div class="container">
            <h1>Search articles</h1>
            <form class="dam-searchform" action="{{ route('article.search') }}" method="GET" role="search">
                <label class="visually-hidden" for="article-search">Title, author, keyword or DOI</label>
                <input id="article-search" type="search" name="q" value="{{ $query }}" placeholder="Title, author, keyword or DOI">
                <button class="dam-button" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
            </form>
        </div>
    </div>
    <div class="container dam-section dam-split">
        <div>
            @if ($query === '')
                <div class="dam-empty"><p>Enter a keyword, author, DOI or article title above to search.</p></div>
            @elseif ($articles->count())
                <p class="dam-result-count">{{ $articles->total() }} {{ $articles->total() === 1 ? 'result' : 'results' }} for <strong>{{ $query }}</strong></p>
                @include('partials.articles')
                {{ $articles->links('pagination::bootstrap-4') }}
            @else
                <div class="dam-empty"><p>No articles found for <strong>{{ $query }}</strong>. Try a broader keyword or an author name.</p></div>
            @endif
        </div>
        <aside>@include('partials.quicklinks1')</aside>
    </div>
@endsection
