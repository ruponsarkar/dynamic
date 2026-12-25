{{-- $person --}}
@php
    $personInitials = collect(explode(' ', trim((string) $person->name)))->filter()->map(function ($part) { return mb_substr($part, 0, 1); })->take(2)->implode('');
@endphp
<span class="dam-portrait">
    <span @if(!empty($person->image)) hidden @endif aria-hidden="true">{{ $personInitials }}</span>
    @if(!empty($person->image))
        <img src="{{ asset('assets/img/editor-img/' . $person->image) }}" alt="" width="240" height="280" loading="lazy" onerror="this.hidden=true; this.previousElementSibling.hidden=false;">
    @endif
</span>
