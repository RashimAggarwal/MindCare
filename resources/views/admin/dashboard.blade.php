@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Admin analytics</p>
    <h1>System reports and mental health trends.</h1>
    <p>View users, assessments, common issues, average scores, and daily activity.</p>
</section>

<section class="dashboard-grid">
    <article class="stat-card"><span>Total Users</span><strong>{{ $totalUsers }}</strong></article>
    <article class="stat-card"><span>Assessments</span><strong>{{ $totalAssessments }}</strong></article>
    <article class="stat-card"><span>Average Score</span><strong>{{ $averageScore }}</strong></article>
</section>

<section class="dashboard-grid">
    <article class="content-panel">
        <h2>Most Common Issues</h2>
        @foreach ($commonIssues as $issue)
            <div class="bar-row"><span>{{ ucfirst($issue->test_type) }}</span><strong style="width: {{ min(100, $issue->total * 18) }}%">{{ $issue->total }}</strong></div>
        @endforeach
    </article>
    <article class="content-panel">
        <h2>Severity Levels</h2>
        @foreach ($levels as $level)
            <div class="bar-row"><span>{{ $level->level }}</span><strong style="width: {{ min(100, $level->total * 18) }}%">{{ $level->total }}</strong></div>
        @endforeach
    </article>
    <article class="content-panel wide">
        <h2>Daily Assessments</h2>
        @foreach ($dailyAssessments as $day)
            <div class="bar-row"><span>{{ $day->day }}</span><strong style="width: {{ min(100, $day->total * 18) }}%">{{ $day->total }}</strong></div>
        @endforeach
        <div class="hero-actions">
            <a class="button secondary" href="{{ route('admin.users') }}">Users</a>
            <a class="button secondary" href="{{ route('admin.questions') }}">Questions</a>
            <a class="button secondary" href="{{ route('admin.reports') }}">Reports</a>
            <a class="button secondary" href="{{ route('admin.appointments') }}">Appointments</a>
            <a class="button secondary" href="{{ route('admin.resources') }}">Resources</a>
        </div>
    </article>
</section>
@endsection
