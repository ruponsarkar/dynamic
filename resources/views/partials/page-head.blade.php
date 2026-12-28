{{-- $heading, optional $lead --}}
<div class="dam-pagehead">
    <div class="container">
        <nav class="dam-crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> <span aria-current="page">{{ $heading }}</span></nav>
        <h1>{{ $heading }}</h1>
        @if(!empty($lead))<p>{{ $lead }}</p>@endif
    </div>
</div>
