{{-- $services, optional $indexingSlider --}}
<ul class="{{ empty($indexingSlider) ? 'dam-indexing' : 'dam-slides dam-index-slides' }}" @if(!empty($indexingSlider)) tabindex="0" aria-labelledby="indexing-heading" @endif>
    @foreach($services as $service)
        @php
            $serviceName = trim($service->name ?? '') ?: 'Indexing service';
            $serviceUrl = trim($service->link ?? '');
            $serviceHost = strtolower(parse_url($serviceUrl, PHP_URL_HOST) ?: '');
            // google.com links are placeholders entered in the admin panel, not real services.
            $serviceLinked = filter_var($serviceUrl, FILTER_VALIDATE_URL)
                && in_array(strtolower(parse_url($serviceUrl, PHP_URL_SCHEME) ?: ''), ['http', 'https'], true)
                && $serviceHost !== 'google.com'
                && substr($serviceHost, -11) !== '.google.com';
            $serviceTag = $serviceLinked ? 'a' : 'div';
        @endphp
        <li>
            <{{ $serviceTag }} @if($serviceLinked) href="{{ $serviceUrl }}" target="_blank" rel="noopener noreferrer" @endif>
                @if(!empty($service->img))
                    <img src="{{ asset('assets/indexing/img/' . $service->img) }}" alt="" width="160" height="64" onerror="this.remove()">
                @endif
                <span>{{ $serviceName }}</span>
            </{{ $serviceTag }}>
        </li>
    @endforeach
</ul>
