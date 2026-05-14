@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Admin</p>
    <h1>Counseling appointment requests.</h1>
    <p>Review support requests submitted by users.</p>
</section>
<section class="content-panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Preferred Date</th><th>Status</th><th>Concern</th></tr></thead>
            <tbody>
                @forelse ($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->name }}</td>
                        <td>{{ $appointment->email }}</td>
                        <td>{{ $appointment->phone }}</td>
                        <td>{{ $appointment->preferred_date->format('M d, Y') }}</td>
                        <td>{{ $appointment->status }}</td>
                        <td>{{ $appointment->concern }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No appointment requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $appointments->links() }}
</section>
@endsection
