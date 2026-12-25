<a class="dam-brand" href="{{ url('/') }}" aria-label="{{ config('brand.full_name') }} home">
    @include('partials.brand-logo')
    <span>
        <strong>{{ config('brand.name') }}</strong>
        <small>{{ config('brand.short_full_name') }}</small>
    </span>
</a>
