@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Admin</p>
    <h1>Assessment reports.</h1>
</section>
<section class="content-panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>User</th><th>Type</th><th>Score</th><th>Result</th><th>Date</th></tr></thead>
            <tbody>
                @foreach ($assessments as $assessment)
                    <tr>
                        <td>{{ $assessment->user->name ?? 'Anonymous' }}</td>
                        <td>{{ ucfirst($assessment->test_type) }}</td>
                        <td>{{ $assessment->score }}</td>
                        <td>{{ $assessment->level }}</td>
                        <td>{{ $assessment->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $assessments->links() }}
</section>
@endsection
