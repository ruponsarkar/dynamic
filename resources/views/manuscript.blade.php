@extends('layouts.app')

@section('title', 'Manuscript')

@section('content')
    @include('partials.page-head', ['heading' => 'Submit a manuscript', 'lead' => 'Complete the details below and upload your paper. You can follow its progress from your author dashboard.'])
    <div class="container dam-section dam-split">
        <div>
            @include('partials.form-feedback')
            <form class="dam-form" method="POST" action="{{ url('submit_manuscript') }}" enctype="multipart/form-data">
                @csrf
                <h2><i class="bi bi-file-earmark-text" aria-hidden="true"></i> Your manuscript</h2>
                <div class="dam-form-grid">
                    <div class="is-wide">
                        <label for="manuscript-title">Manuscript title</label>
                        <input class="form-control" type="text" id="manuscript-title" name="manuscript" value="{{ old('manuscript') }}" required>
                    </div>
                    <div class="is-wide">
                        <label for="journal-id">Journal</label>
                        <select class="form-select" id="journal-id" name="journal" required>
                            <option value="">Select a journal</option>
                            @foreach ($journals as $data)
                                <option value="{{ $data->j_id }}" {{ old('journal') == $data->j_id ? 'selected' : '' }}>{{ $data->j_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="article-type">Article type</label>
                        <select class="form-select" id="article-type" name="type" required>
                            <option value="">Select a type</option>
                        <option value="Research article" {{ old('type') == 'Research article' ? 'selected' : '' }}>Research article</option>
                        <option value="Review article" {{ old('type') == 'Review article' ? 'selected' : '' }}>Review article</option>
                        <option value="Short Communication" {{ old('type') == 'Short Communication' ? 'selected' : '' }}>Short Communication</option>
                        <option value="Case Report" {{ old('type') == 'Case Report' ? 'selected' : '' }}>Case Report</option>
                        <option value="Letter to editor" {{ old('type') == 'Letter to editor' ? 'selected' : '' }}>Letter to editor</option>
                        </select>
                    </div>
                    <div>
                        <label for="submission-mode">Mode</label>
                        <select class="form-select" id="submission-mode" name="mode" required>
                            <option value="">Select a mode</option>
                        <option value="Normal Mode" {{ old('mode') == 'Normal Mode' ? 'selected' : '' }}>Normal Mode</option>
                        <option value="Fast Track Mode" {{ old('mode') == 'Fast Track Mode' ? 'selected' : '' }}>Fast Track Mode</option>
                        </select>
                    </div>
                    <div class="is-wide">
                        <label for="manuscript-file">Manuscript file</label>
                        <input class="form-control" name="file" type="file" id="manuscript-file" accept=".pdf,.docx" aria-describedby="manuscript-file-help" required>
                        <small id="manuscript-file-help">PDF or DOCX, up to 20 MB.</small>
                    </div>
                </div>
                <h2><i class="bi bi-person" aria-hidden="true"></i> Corresponding author</h2>
                <div class="dam-form-grid">
                    <div class="is-wide">
                        <label for="corresponding-author">Full name</label>
                        <input class="form-control" type="text" id="corresponding-author" name="author" value="{{ old('author', $author->name ?? '') }}" autocomplete="name" required>
                    </div>
                    <div>
                        <label for="author-email">Email</label>
                        <input class="form-control" type="email" id="author-email" name="mail" value="{{ old('mail', $author->email ?? '') }}" autocomplete="email" required>
                    </div>
                    <div>
                        <label for="author-mobile">Mobile</label>
                        <input class="form-control" type="text" id="author-mobile" name="mobile" value="{{ old('mobile', $author->mobile ?? '') }}" aria-describedby="author-mobile-help" autocomplete="tel" required>
                        <small id="author-mobile-help">Include your country code.</small>
                    </div>
                    <div class="is-wide">
                        <label for="author-affiliation">Full affiliation</label>
                        <textarea class="form-control" id="author-affiliation" name="affiliation" rows="3" required>{{ old('affiliation', $author->affiliation ?? '') }}</textarea>
                    </div>
                </div>
                <button type="submit" class="dam-button"><i class="bi bi-send" aria-hidden="true"></i> Submit manuscript</button>
            </form>
        </div>
        <aside>
            @include('partials.quicklinks1')
            @include('partials.top_editors')
        </aside>
    </div>
@endsection
