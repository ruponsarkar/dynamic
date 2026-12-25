@extends('layouts.app')

@section('title', 'Author Login')

@section('content')
    <div class="container dam-section dam-auth">
        <div class="dam-auth-intro">
            @include('partials.brand-logo')
            <h1>Author login</h1>
            <p>Submit manuscripts, follow their editorial progress and keep your details in one place.</p>
        </div>
        <div>
            @include('partials.form-feedback')
            <form class="dam-form" method="POST" action="{{ route('author.login.submit') }}">
                @csrf
                <div class="dam-form-grid">
                    <div class="is-wide">
                        <label for="email">Email</label>
                        <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                    </div>
                    <div class="is-wide">
                        <label for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
                    </div>
                </div>
                <button class="dam-button dam-button-block" type="submit"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Log in</button>
            </form>
            <p class="dam-auth-switch">New author? <a href="{{ route('author.register') }}">Create an account</a></p>
        </div>
    </div>
@endsection
