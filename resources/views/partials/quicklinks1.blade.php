@php
    $quickLinks = [
        ['label' => 'Author guidelines', 'url' => url('instructons-for-authors'), 'icon' => 'file-earmark-text'],
        ['label' => 'Review process', 'url' => url('review-process'), 'icon' => 'arrow-repeat'],
        ['label' => 'Publication ethics', 'url' => url('publication-ethics'), 'icon' => 'shield-check'],
        ['label' => 'Contact editorial team', 'url' => url('contact-us'), 'icon' => 'envelope'],
    ];

    foreach (($extraQuickLinks ?? []) as $extraLink) {
        if (!is_array($extraLink) || empty($extraLink['label']) || empty($extraLink['url'])) {
            continue;
        }

        $linkUrl = trim((string) $extraLink['url']);
        $scheme = strtolower(parse_url($linkUrl, PHP_URL_SCHEME) ?: '');
        $host = strtolower((string) parse_url($linkUrl, PHP_URL_HOST));
        $isHttpUrl = in_array($scheme, ['http', 'https'], true) && $host !== '';
        $isExternal = $isHttpUrl && $host !== strtolower(request()->getHost());
        $isLocalPath = $scheme === '' && substr($linkUrl, 0, 1) === '/' && substr($linkUrl, 0, 2) !== '//';
        if (!$isHttpUrl && !$isLocalPath) {
            continue;
        }

        $quickLinks[] = [
            'label' => (string) $extraLink['label'],
            'url' => $linkUrl,
            'external' => $isExternal,
        ];
    }
@endphp
<nav class="dam-quicklinks" aria-label="Quick links">
    <h2 class="dam-panel-head"><i class="bi bi-pen" aria-hidden="true"></i> For authors</h2>
    <a class="dam-button" href="{{ url('manuscript') }}"><i class="bi bi-send" aria-hidden="true"></i> Submit manuscript</a>
    @foreach ($quickLinks as $link)
        <a href="{{ $link['url'] }}" @if (!empty($link['external'])) target="_blank" rel="noopener noreferrer" @endif><i class="bi bi-{{ $link['icon'] ?? 'link-45deg' }}" aria-hidden="true"></i> {{ $link['label'] }}</a>
    @endforeach
</nav>
