{{-- $heading, optional $lead --}}
<div class="dam-pagehead">
    <div class="container">
        <h1>{{ $heading }}</h1>
        @if(!empty($lead))<p>{{ $lead }}</p>@endif
    </div>
</div>
