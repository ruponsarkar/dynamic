{{-- $coverJournal: an uploaded cover, or a designed one when there is none (see config/brand.php) --}}
@php
    $coverPhoto = in_array($coverJournal->photo, config('brand.retired_covers', []), true) ? null : $coverJournal->photo;
    $coverName = trim((string) $coverJournal->j_name);
    $coverPrefix = (string) config('brand.cover_drop_prefix');
    if ($coverPrefix !== '' && stripos($coverName, $coverPrefix) === 0) {
        $coverName = trim(substr($coverName, strlen($coverPrefix)));
    }
    $coverLead = '';
    if (preg_match('/^((?:international |indian )?journal (?:of|for|in))\s+(.+)$/i', $coverName, $coverParts)) {
        [, $coverLead, $coverName] = $coverParts;
    }
    $coverArt = 'matrix';
    foreach ([
        'matrix' => '/multidisciplin|interdisciplin/i',
        'life' => '/agricult|biotech|veterinar|botan|plant|environment|ecolog|biolog/i',
        'health' => '/medic|health|clinic|pharma|nurs|dental|surg/i',
        'arts' => '/\barts?\b|humanit|social|educat|literat|histor|law|language/i',
    ] as $art => $subjects) {
        if (preg_match($subjects, $coverName)) {
            $coverArt = $art;
            break;
        }
    }
@endphp
<span class="dam-cover">
    <span class="dam-cover-design dam-cover-{{ $coverArt }}" @if(!empty($coverPhoto)) hidden @endif>
        @if($coverLead !== '')<small>{{ $coverLead }}</small>@endif
        <strong>{{ $coverName }}</strong>
        <span>@include('partials.brand-mark'){{ config('brand.name') }}</span>
    </span>
    @if(!empty($coverPhoto))
        <img src="{{ asset('assets/journals/img/' . $coverPhoto) }}" alt="" width="534" height="800" decoding="async" onerror="this.hidden=true; this.previousElementSibling.hidden=false;">
    @endif
</span>
