@php
    $authorLoggedIn = session()->has('AuthorLoggedUser');
    $inJournals = request()->is('journals', 'journal/*', 'current-issue/*', 'archives/*', 'editorial-board/*', 'indexings/*', 'certificates/*', 'article/*');
    $inAuthors = request()->is('instructons-for-authors', 'review-process', 'publication-ethics', 'processing-fee', 'copyrights', 'submit-article');
@endphp
<header class="dam-header">
    <div class="container dam-masthead">
        @include('partials.brand')
        <p class="dam-descriptor">{{ config('brand.descriptor') }}</p>
        <div class="dam-masthead-links">
            <a href="{{ route('article.search') }}"><i class="bi bi-search" aria-hidden="true"></i> Search articles</a>
            <a href="{{ $authorLoggedIn ? route('author.dashboard') : route('author.login') }}"><i class="bi bi-person" aria-hidden="true"></i> {{ $authorLoggedIn ? 'Author dashboard' : 'Author login' }}</a>
            <a class="dam-button" href="{{ url('manuscript') }}">Submit manuscript</a>
        </div>
        <button class="dam-nav-toggle" type="button" aria-expanded="false" aria-controls="dam-nav"><i class="bi bi-list" aria-hidden="true"></i> <span>Menu</span></button>
    </div>
    <div class="dam-navbar">
        <nav class="container dam-nav" id="dam-nav" aria-label="Main navigation">
            <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Home</a>
            <details class="dam-menu">
                <summary @if($inJournals) class="is-current" @endif>Journals</summary>
                <div class="dam-menu-panel dam-menu-wide">
                    <a class="dam-menu-title" href="{{ url('journals') }}"><i class="bi bi-grid" aria-hidden="true"></i> View all journals</a>
                    @foreach($journals as $navJournal)
                        <div class="dam-menu-journal">
                            <a class="dam-menu-title" href="{{ url('journal/' . $navJournal->slug) }}">{{ $navJournal->j_name }}</a>
                            <div>
                                <a href="{{ url('current-issue/' . $navJournal->slug) }}"><i class="bi bi-journal-text" aria-hidden="true"></i> Current issue</a>
                                <a href="{{ url('archives/' . $navJournal->slug) }}"><i class="bi bi-archive" aria-hidden="true"></i> Archive</a>
                                <a href="{{ url('editorial-board/' . $navJournal->slug) }}"><i class="bi bi-people" aria-hidden="true"></i> Editorial board</a>
                                <a href="{{ url('indexings/' . $navJournal->slug) }}"><i class="bi bi-patch-check" aria-hidden="true"></i> Indexing</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </details>
            <details class="dam-menu">
                <summary @if($inAuthors) class="is-current" @endif>For authors</summary>
                <div class="dam-menu-panel">
                    <a href="{{ url('submit-article') }}"><i class="bi bi-upload" aria-hidden="true"></i> How to submit</a>
                    <a href="{{ url('instructons-for-authors') }}"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> Author guidelines</a>
                    <a href="{{ url('review-process') }}"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Review process</a>
                    <a href="{{ url('publication-ethics') }}"><i class="bi bi-shield-check" aria-hidden="true"></i> Publication ethics</a>
                    <a href="{{ url('processing-fee') }}"><i class="bi bi-cash-coin" aria-hidden="true"></i> Article processing charges</a>
                    <a href="{{ url('copyrights') }}"><i class="bi bi-c-circle" aria-hidden="true"></i> Copyright</a>
                </div>
            </details>
            <a href="{{ url('about-us') }}" @if(request()->is('about-us')) aria-current="page" @endif>About us</a>
            <a href="{{ url('payments') }}" @if(request()->is('payments')) aria-current="page" @endif>Payments</a>
            <a href="{{ url('contact-us') }}" @if(request()->is('contact-us')) aria-current="page" @endif>Contact</a>
            {{-- Small screens only: the masthead links move in here --}}
            <div class="dam-nav-extra">
                <a href="{{ route('article.search') }}">Search articles</a>
                <a href="{{ $authorLoggedIn ? route('author.dashboard') : route('author.login') }}">{{ $authorLoggedIn ? 'Author dashboard' : 'Author login' }}</a>
                <a class="dam-button" href="{{ url('manuscript') }}">Submit manuscript</a>
            </div>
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
            toggle.lastElementChild.textContent = open ? 'Close' : 'Menu';
            toggle.firstElementChild.className = 'bi bi-' + (open ? 'x-lg' : 'list');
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
