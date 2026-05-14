@extends('layouts.app')

@section('content')
<section class="auth-shell">
    <div class="auth-copy">
        <p class="eyebrow">Welcome back</p>
        <h1>Continue your private wellness journey.</h1>
        <p>Log in to review your assessment guidance, keep track of your wellbeing, and return to support resources whenever you need them.</p>
        <div class="auth-highlights">
            <span>Private dashboard</span>
            <span>Saved guidance</span>
            <span>Calm support planning</span>
        </div>
    </div>

    <form class="auth-card" action="{{ route('login.store') }}" method="post">
        @csrf
        <div class="auth-card-heading">
            <h2>Login</h2>
            <p>Access your MindCare account.</p>
        </div>

        <label class="field">
            <span>Email address</span>
            <input type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email">
            @error('email')
                <small>{{ $message }}</small>
            @enderror
        </label>

        <label class="field">
            <span>Password</span>
            <input type="password" name="password" placeholder="Enter your password" autocomplete="current-password">
            @error('password')
                <small>{{ $message }}</small>
            @enderror
        </label>

        <div class="form-meta">
            <label class="check-field">
                <input type="checkbox" name="remember">
                <span>Remember me</span>
            </label>
            <a href="{{ route('password.request') }}">Forgot password?</a>
        </div>

        <button class="button primary full" type="submit">Login</button>
        <p class="auth-switch">New to MindCare? <a href="{{ route('signup') }}">Create an account</a></p>
    </form>
</section>
@endsection
