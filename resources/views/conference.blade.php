@extends('layouts.app')

@section('title', 'Conference Proceedings')

@section('content')
    @include('partials.page-head', ['heading' => 'Conference proceedings'])
    <div class="container dam-section dam-split">
        <div>
            @forelse ($confrence as $item)
                <a class="dam-proceeding" href="{{ asset('assets/conference/' . $item->file) }}" target="_blank" rel="noopener noreferrer">{{ $item->title }}</a>
            @empty
                <div class="dam-empty"><p>No conference proceedings have been published yet.</p></div>
            @endforelse
        </div>
        <aside>
            @include('partials.quicklinks1', ['extraQuickLinks' => [
                  ['label' => 'Indexing & abstracting', 'url' => url('indexing')],
                  ['label' => 'Publication fees', 'url' => url('publication-fees')],
                  ['label' => 'Open access policy', 'url' => url('open-access-policy-licensing-and-copyright')],
                  ['label' => 'Plagiarism policy', 'url' => url('plagiarism-policy')],
                  ['label' => 'Fast track review', 'url' => url('fast-track-review-and-publication')],
                  ['label' => 'Peer review process', 'url' => url('peer-review-process')],
                  ['label' => 'Waiver and discounts', 'url' => url('waiver-and-discounts')],
                  ['label' => 'Conflicts of interest', 'url' => url('conflicts-of-interest')],
                  ['label' => 'Terms and conditions', 'url' => url('terms-and-conditions')],
                  ['label' => 'Corrections and retraction', 'url' => url('corrections-and-retraction')],
                  ['label' => 'Digital preservation', 'url' => url('digital-preservation')],
                  ['label' => 'Misconduct and sanctions', 'url' => url('misconduct-and-sanctions')],
                  ['label' => 'Privacy statement', 'url' => url('privacy-statement')],
                  ['label' => 'Complaints and appeals', 'url' => url('complaints-and-appeals')],
              ]])
        </aside>
    </div>
@endsection
