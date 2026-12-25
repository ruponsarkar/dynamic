{{-- The logo uploaded in the admin panel, or the built-in mark until there is one --}}
@if (!empty($assets->logo) && !in_array($assets->logo, config('brand.retired_logos', []), true))
    <img class="dam-logo" src="{{ asset('assets/homeAssets/' . $assets->logo) }}" alt="">
@else
    @include('partials.brand-mark')
@endif
