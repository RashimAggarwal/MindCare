@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">Mental health self-assessment system</p>
        <h1>Understand your mental health status with calm, private guidance.</h1>
        <p class="hero-text">MindCare combines structured screening, result history, mood tracking, resources, counseling requests, and admin analytics in one professional Laravel MVC platform.</p>
        <div class="hero-actions">
            <a class="button primary" href="{{ route('assessment.create') }}">Take Assessment</a>
            <a class="button secondary" href="{{ route('signup') }}">Create Account</a>
        </div>
        <div class="trust-strip" aria-label="Platform highlights">
            <span>Confidential</span>
            <span>Guided</span>
            <span>Professional support</span>
        </div>
    </div>
    <div class="hero-panel" aria-label="Wellness dashboard preview">
        <div class="hero-dashboard-top">
            <div>
                <span>Today</span>
                <strong>Wellness Overview</strong>
            </div>
            <em>Secure</em>
        </div>
        <div class="score-ring">
            <span>74</span>
            <p>Support readiness</p>
        </div>
        <div class="metric-grid">
            <div><span>Tests</span><strong>3 types</strong></div>
            <div><span>History</span><strong>Tracked</strong></div>
            <div><span>Mood</span><strong>Daily</strong></div>
            <div><span>Admin</span><strong>Analytics</strong></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <p class="eyebrow">Built with Laravel MVC</p>
        <h2>A complete PHP platform for assessment, interpretation, and guidance.</h2>
    </div>
    <div class="feature-grid">
        <article class="feature-card">
            <span class="icon">01</span>
            <h3>Validated-style Screening</h3>
            <p>Clear response scales help users reflect on mood, worry, sleep, energy, focus, support, and daily functioning.</p>
        </article>
        <article class="feature-card">
            <span class="icon">02</span>
            <h3>Instant Interpretation</h3>
            <p>The app calculates a wellness score and explains whether the user may be experiencing low, moderate, or high distress.</p>
        </article>
        <article class="feature-card">
            <span class="icon">03</span>
            <h3>Actionable Guidance</h3>
            <p>Results include practical next steps, resource links, and professional support recommendations when needed.</p>
        </article>
    </div>
</section>

<section class="statement-band">
    <div>
        <p class="eyebrow">Project objective</p>
        <h2>To develop a PHP-based platform for individuals to self-assess their mental health status and receive actionable guidance for support.</h2>
    </div>
    <a class="button light" href="{{ route('about') }}">Read Objective</a>
</section>
@endsection
