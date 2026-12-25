<div class="dam-certificates">
    @foreach ($certificates as $certificate)
        <figure>
            <a href="{{ asset('assets/certificates/img/' . $certificate->img) }}" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('assets/certificates/img/' . $certificate->img) }}" alt="{{ $certificate->title ?: 'Certificate' }}" loading="lazy">
            </a>
            @if ($certificate->title)<figcaption>{{ $certificate->title }}</figcaption>@endif
        </figure>
    @endforeach
</div>
