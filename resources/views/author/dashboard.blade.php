@extends('layouts.app')

@section('title', 'Author Dashboard')

@section('content')
    <div class="dam-pagehead">
        <div class="container dam-dashboard-head">
            <div>
                <h1>Welcome, {{ $author->name }}</h1>
                <p>Track your submissions and stay up to date with their editorial progress.</p>
            </div>
            <div class="dam-actions">
                <a class="dam-button" href="{{ url('manuscript') }}"><i class="bi bi-send" aria-hidden="true"></i> Submit a manuscript</a>
                <form method="POST" action="{{ route('author.logout') }}">
                    @csrf
                    <button class="dam-button dam-button-line" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Log out</button>
                </form>
            </div>
        </div>
    </div>
    <div class="container dam-section">
        @include('partials.form-feedback')
        <div class="dam-section-head">
            <h2><i class="bi bi-file-earmark-text" aria-hidden="true"></i> Manuscript submissions</h2>
            <span>{{ $manuscripts->count() }} {{ \Illuminate\Support\Str::plural('submission', $manuscripts->count()) }}</span>
        </div>
        @if ($manuscripts->count())
            <div class="table-responsive">
                <table class="table dam-table align-middle mb-0">
                    <thead><tr><th>Manuscript</th><th>Journal</th><th>Type</th><th>Submitted</th><th>Status</th><th>Recent history</th></tr></thead>
                    <tbody>
                        @foreach ($manuscripts as $manuscript)
                            <tr>
                                <td><strong>{{ $manuscript->manuscript }}</strong><small>Reference {{ $manuscript->muuid }}</small></td>
                                <td>{{ $manuscript->journal }}</td>
                                <td>{{ $manuscript->type }}</td>
                                <td>{{ $manuscript->date }}</td>
                                <td><span class="dam-status dam-status-{{ $manuscript->status }}">{{ $statusLabels[$manuscript->status] ?? 'Rejected' }}</span></td>
                                <td>
                                    @forelse ($statusHistory->get($manuscript->muuid, collect())->take(3) as $history)
                                        <div class="dam-history"><span>{{ $statusLabels[$history->status] ?? 'Rejected' }}</span><small>{{ $history->date }}</small></div>
                                    @empty
                                        <span class="text-muted">No updates yet</span>
                                    @endforelse
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="dam-empty">
                <p>You haven’t submitted a manuscript yet. <a href="{{ url('manuscript') }}">Start a submission</a> to follow its progress here.</p>
            </div>
        @endif
    </div>
@endsection
