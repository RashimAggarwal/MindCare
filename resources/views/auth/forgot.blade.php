@extends('layouts.app')

@section('content')
<section class="auth-shell">
    <div class="auth-copy">
        <p class="eyebrow">Account recovery</p>
        <h1>Reset your password securely.</h1>
        <p>Enter your email address. In production, Laravel can send a reset link through your configured mail service.</p>
    </div>

    <form class="auth-card" action="{{ route('password.email') }}" method="post">
        @csrf
        <div class="auth-card-heading">
            <h2>Reset Password</h2>
            <p>Demo-ready password recovery screen.</p>
        </div>
        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif
        <label class="field">
            <span>Email address</span>
            <input type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}">
            @error('email')
                <small>{{ $message }}</small>
            @enderror
        </label>
        <button class="button primary full" type="submit">Send Reset Instructions</button>
    </form>
</section>
@endsection
