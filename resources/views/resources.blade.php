@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Support resources</p>
    <h1>Find the next helpful conversation.</h1>
    <p>Use these options to plan support for yourself, a friend, a student, or a family member.</p>
</section>

<section class="resource-grid">
    <article class="resource-card priority">
        <h2>Immediate risk</h2>
        <p>If there is risk of harm to yourself or someone else, contact local emergency services right away or go to the nearest emergency department.</p>
        <a href="tel:112">Call Emergency Support</a>
    </article>
    <article class="resource-card">
        <h2>Professional help</h2>
        <p>Speak with a licensed counselor, psychologist, psychiatrist, doctor, or a trusted campus wellbeing officer.</p>
    </article>
    <article class="resource-card">
        <h2>Trusted person</h2>
        <p>Share what you are experiencing with someone safe. A clear sentence can help: "I am struggling and I need support today."</p>
    </article>
    <article class="resource-card">
        <h2>Daily reset</h2>
        <p>Try a small reset: drink water, take ten slow breaths, step outside briefly, and choose one manageable task.</p>
    </article>
</section>

<section class="section">
    <div class="section-heading">
        <p class="eyebrow">Resource center</p>
        <h2>Educational content for anxiety, depression, stress, sleep, and balance.</h2>
    </div>
    <div class="feature-grid">
        @forelse ($articles as $article)
            <article class="feature-card">
                <span class="icon">{{ strtoupper(substr($article->category, 0, 2)) }}</span>
                <h3>{{ $article->title }}</h3>
                <p>{{ $article->summary }}</p>
                @if ($article->video_url)
                    <a href="{{ $article->video_url }}">Open video</a>
                @endif
            </article>
        @empty
            <article class="feature-card">
                <h3>No resources yet</h3>
                <p>Admin can add articles from the admin panel.</p>
            </article>
        @endforelse
    </div>
</section>

<section class="statement-band">
    <div>
        <p class="eyebrow">Need quick guidance?</p>
        <h2>Use the floating robot assistant at the bottom-right corner for instant FAQ support.</h2>
    </div>
    <a class="button light" href="{{ route('assessment.create') }}">Take Assessment</a>
</section>
@endsection
