@extends('layouts.app')

@section('content')
<section class="result-shell {{ $result['tone'] }}">
    <div class="result-score">
        <span>Your score</span>
        <strong>{{ $result['score'] }}</strong>
        <p>{{ $result['level'] }}</p>
    </div>
    <div class="result-copy">
        <p class="eyebrow">Personal guidance</p>
        <h1>{{ $result['level'] }}</h1>
        <p>{{ $result['summary'] }}</p>
        <div class="guidance-list">
            @foreach ($result['guidance'] as $item)
                <div>
                    <span>OK</span>
                    <p>{{ $item }}</p>
                </div>
            @endforeach
        </div>
        <div class="hero-actions">
            <a class="button primary" href="{{ route('assessment.create') }}">Retake Assessment</a>
            <a class="button secondary" href="{{ route('resources') }}">Open Resources</a>
            @auth
                <a class="button secondary" href="{{ route('history') }}">View History</a>
            @endauth
            <button class="button secondary" type="button" onclick="window.print()">Download PDF Report</button>
        </div>
    </div>
</section>
@endsection
