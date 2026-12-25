@extends('layouts.app')

@section('title', 'Author Register')

@section('content')
    <div class="container dam-section dam-auth">
        <div class="dam-auth-intro">
            @include('partials.brand-logo')
            <h1>Create your author account</h1>
            <p>Submit manuscripts, follow their editorial progress and keep your details in one place.</p>
        </div>
        <div>
            @include('partials.form-feedback')
            <form class="dam-form" method="POST" action="{{ route('author.register.submit') }}">
                @csrf
                <div class="dam-form-grid">
                    <div class="is-wide">
                        <label for="name">Full name</label>
                        <input class="form-control" id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
                    </div>
                    <div>
                        <label for="email">Email</label>
                        <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                    </div>
                    <div>
                        <label for="mobile">Mobile</label>
                        <input class="form-control" id="mobile" type="text" name="mobile" value="{{ old('mobile') }}" autocomplete="tel" required>
                    </div>
                    <div class="is-wide">
                        <label for="affiliation">Affiliation</label>
                        <textarea class="form-control" id="affiliation" name="affiliation" rows="3" required>{{ old('affiliation') }}</textarea>
                    </div>
                    <div>
                        <label for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password" autocomplete="new-password" required>
                    </div>
                    <div>
                        <label for="password_confirmation">Confirm password</label>
                        <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                    </div>
                </div>
                <button class="dam-button dam-button-block" type="submit"><i class="bi bi-person-plus" aria-hidden="true"></i> Create account</button>
            </form>
            <p class="dam-auth-switch">Already registered? <a href="{{ route('author.login') }}">Log in</a></p>
        </div>
    </div>
@endsection
