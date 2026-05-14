@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Assessment history</p>
    <h1>Track your progress over time.</h1>
    <p>Review previous tests by date, type, score, and result category.</p>
</section>

<section class="content-panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Test Type</th><th>Score</th><th>Result</th><th>Summary</th></tr></thead>
            <tbody>
                @forelse ($assessments as $assessment)
                    <tr>
                        <td>{{ $assessment->created_at->format('M d, Y') }}</td>
                        <td>{{ ucfirst($assessment->test_type) }}</td>
                        <td>{{ $assessment->score }}</td>
                        <td>{{ $assessment->level }}</td>
                        <td>{{ $assessment->summary }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No history yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $assessments->links() }}
</section>
@endsection
