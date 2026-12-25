@if (($top_editors ?? collect())->isNotEmpty())
    <section class="dam-side-editors">
        <h2 class="dam-panel-head"><i class="bi bi-people" aria-hidden="true"></i> Top editors</h2>
        @foreach ($top_editors->take(5) as $topEditor)
            <div>
                @include('partials.portrait', ['person' => $topEditor])
                <p><strong>{{ $topEditor->name }}</strong>{{ $topEditor->university }}</p>
            </div>
        @endforeach
    </section>
@endif
