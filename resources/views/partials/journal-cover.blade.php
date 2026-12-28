{{-- $coverJournal: an uploaded cover, or a designed one when there is none (see App\Support\JournalCover) --}}
@php
    $cover = \App\Support\JournalCover::describe($coverJournal);
@endphp
<span class="dam-cover">
    <span class="dam-cover-design dam-cover-{{ $cover['art'] }}" @if($cover['photo']) hidden @endif>
        @if($cover['lead'] !== '')<small>{{ $cover['lead'] }}</small>@endif
        <strong>{{ $cover['name'] }}</strong>
        <span>@include('partials.brand-mark'){{ config('brand.name') }}</span>
    </span>
    @if($cover['photo'])
        <img src="{{ asset('assets/journals/img/' . $cover['photo']) }}" alt="" width="534" height="800" decoding="async" onerror="this.hidden=true; this.previousElementSibling.hidden=false;">
    @endif
</span>
