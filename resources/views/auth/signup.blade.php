@extends('layouts.app')

@section('content')
<section class="auth-shell">
    <div class="auth-copy">
        <p class="eyebrow">Create your space</p>
        <h1>Build a calmer habit around self-awareness.</h1>
        <p>Sign up to keep your wellness checks organized, save guidance, and return to professional support resources with a clear plan.</p>
        <div class="auth-highlights">
            <span>Assessment history</span>
            <span>Guided next steps</span>
            <span>Lavender calm design</span>
        </div>
    </div>

    <form class="auth-card" action="{{ route('signup.store') }}" method="post">
        @csrf
        <div class="auth-card-heading">
            <h2>Sign Up</h2>
            <p>Create your MindCare account.</p>
        </div>

        <label class="field">
            <span>Full name</span>
            <input type="text" name="name" placeholder="Your name" value="{{ old('name') }}" autocomplete="name">
            @error('name')
                <small>{{ $message }}</small>
            @enderror
        </label>

        <label class="field">
            <span>Email address</span>
            <input type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email">
            @error('email')
                <small>{{ $message }}</small>
            @enderror
        </label>

        <div class="field-grid">
            <label class="field">
                <span>Age</span>
                <input type="number" name="age" placeholder="21" value="{{ old('age') }}" min="10" max="100">
                @error('age')
                    <small>{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Gender</span>
                <input type="text" name="gender" placeholder="Optional" value="{{ old('gender') }}">
                @error('gender')
                    <small>{{ $message }}</small>
                @enderror
            </label>
        </div>

        <label class="field">
            <span>Phone optional</span>
            <input type="tel" name="phone" placeholder="+91 ..." value="{{ old('phone') }}" autocomplete="tel">
            @error('phone')
                <small>{{ $message }}</small>
            @enderror
        </label>

        <label class="field">
            <span>Password</span>
            <input type="password" name="password" placeholder="Create a strong password" autocomplete="new-password">
            @error('password')
                <small>{{ $message }}</small>
            @enderror
        </label>

        <label class="field">
            <span>Confirm password</span>
            <input type="password" name="password_confirmation" placeholder="Repeat your password" autocomplete="new-password">
        </label>

        <label class="check-field consent">
            <input type="checkbox" name="terms">
            <span>I understand MindCare is educational and not a medical diagnosis.</span>
        </label>
        @error('terms')
            <p class="error">{{ $message }}</p>
        @enderror

        <button class="button primary full" type="submit">Create Account</button>
        <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </form>
</section>
@endsection
