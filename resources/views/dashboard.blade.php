@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Dashboard</p>
    <h1>Your wellness command center.</h1>
    <p>Track assessments, mood, counseling requests, and reminders from one calm space.</p>
</section>

<section class="dashboard-grid">
    <article class="content-panel">
        <h2>Daily Mood Tracker</h2>
        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif
        <form class="mini-form" action="{{ route('mood.store') }}" method="post">
            @csrf
            <select name="mood">
                <option>Happy</option>
                <option>Neutral</option>
                <option>Sad</option>
                <option>Stressed</option>
                <option>Calm</option>
            </select>
            <input name="note" placeholder="Short note optional">
            <button class="button primary" type="submit">Save Mood</button>
        </form>
        <div class="mood-chart">
            @forelse ($moods as $mood)
                <span title="{{ $mood->entry_date->format('M d') }}">{{ $mood->mood }}</span>
            @empty
                <p>No mood entries yet.</p>
            @endforelse
        </div>
    </article>

    <article class="content-panel">
        <h2>Reminders</h2>
        <div class="guidance-list">
            <div><span>OK</span><p>Take a wellness check every week.</p></div>
            <div><span>OK</span><p>Drink water and take short movement breaks.</p></div>
            <div><span>OK</span><p>Practice mindfulness for five minutes today.</p></div>
        </div>
    </article>

    <article class="content-panel wide">
        <h2>Recent Assessments</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Type</th><th>Score</th><th>Result</th></tr></thead>
                <tbody>
                    @forelse ($assessments as $assessment)
                        <tr>
                            <td>{{ $assessment->created_at->format('M d, Y') }}</td>
                            <td>{{ ucfirst($assessment->test_type) }}</td>
                            <td>{{ $assessment->score }}</td>
                            <td>{{ $assessment->level }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No saved assessments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="hero-actions">
            <a class="button primary" href="{{ route('assessment.create') }}">Take Assessment</a>
            <a class="button secondary" href="{{ route('appointment.create') }}">Request Counseling</a>
        </div>
    </article>
</section>
@endsection
