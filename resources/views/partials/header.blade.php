@php
    $authorLoggedIn = session()->has('AuthorLoggedUser');
    $inJournals = request()->is('journals', 'journal/*', 'current-issue/*', 'archives/*', 'editorial-board/*', 'indexings/*', 'certificates/*', 'article/*');
    $inAuthors = request()->is('instructons-for-authors', 'review-process', 'publication-ethics', 'processing-fee', 'copyrights', 'submit-article');
@endphp
<header class="dam-header">
    <div class="dam-utility">
        <div class="container">
            <span>{{ config('brand.descriptor') }}</span>
            <a href="{{ route('article.search') }}"><i class="bi bi-search" aria-hidden="true"></i> Search articles</a>
            <a href="{{ $authorLoggedIn ? route('author.dashboard') : route('author.login') }}"><i class="bi bi-person" aria-hidden="true"></i> {{ $authorLoggedIn ? 'Author dashboard' : 'Author login' }}</a>
        </div>
    </div>
    <div class="container dam-masthead">
        @include('partials.brand')
        <button class="dam-nav-toggle" type="button" aria-expanded="false" aria-controls="dam-nav">Menu</button>
        <nav class="dam-nav" id="dam-nav" aria-label="Main navigation">
            <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Home</a>
            <details class="dam-menu">
                <summary @if($inJournals) class="is-current" @endif>Journals</summary>
                <div class="dam-menu-panel dam-menu-wide">
                    <a class="dam-menu-title" href="{{ url('journals') }}">View all journals</a>
                    @foreach($journals as $navJournal)
                        <div class="dam-menu-journal">
                            <a class="dam-menu-title" href="{{ url('journal/' . $navJournal->slug) }}">{{ $navJournal->j_name }}</a>
                            <div>
                                <a href="{{ url('current-issue/' . $navJournal->slug) }}">Current issue</a>
                                <a href="{{ url('archives/' . $navJournal->slug) }}">Archive</a>
                                <a href="{{ url('editorial-board/' . $navJournal->slug) }}">Editorial board</a>
                                <a href="{{ url('indexings/' . $navJournal->slug) }}">Indexing</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </details>
            <details class="dam-menu">
                <summary @if($inAuthors) class="is-current" @endif>For authors</summary>
                <div class="dam-menu-panel">
                    <a href="{{ url('submit-article') }}">How to submit</a>
                    <a href="{{ url('instructons-for-authors') }}">Author guidelines</a>
                    <a href="{{ url('review-process') }}">Review process</a>
                    <a href="{{ url('publication-ethics') }}">Publication ethics</a>
                    <a href="{{ url('processing-fee') }}">Article processing charges</a>
                    <a href="{{ url('copyrights') }}">Copyright</a>
                </div>
            </details>
            <a href="{{ url('about-us') }}" @if(request()->is('about-us')) aria-current="page" @endif>About us</a>
            <a href="{{ url('payments') }}" @if(request()->is('payments')) aria-current="page" @endif>Payments</a>
            <a href="{{ url('contact-us') }}" @if(request()->is('contact-us')) aria-current="page" @endif>Contact</a>
            <a class="dam-button" href="{{ url('manuscript') }}">Submit manuscript</a>
        </nav>
    </div>
</header>
<script>
    (() => {
        const header = document.querySelector('.dam-header');
        const toggle = header.querySelector('.dam-nav-toggle');
        const menus = [...header.querySelectorAll('.dam-menu')];
        toggle.addEventListener('click', () => {
            const open = header.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
            toggle.textContent = open ? 'Close' : 'Menu';
        });
        menus.forEach((menu) => menu.addEventListener('toggle', () => {
            if (menu.open) menus.forEach((other) => { if (other !== menu) other.open = false; });
        }));
        document.addEventListener('click', (event) => {
            menus.forEach((menu) => { if (!menu.contains(event.target)) menu.open = false; });
        });
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            menus.filter((menu) => menu.open).forEach((menu) => {
                menu.open = false;
                menu.querySelector('summary').focus();
            });
        });
    })();
</script>
