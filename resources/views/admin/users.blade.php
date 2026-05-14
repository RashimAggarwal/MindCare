@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Admin</p>
    <h1>Manage users.</h1>
</section>
<section class="content-panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Age</th><th>Gender</th><th>Admin</th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->age }}</td><td>{{ $user->gender }}</td><td>{{ $user->is_admin ? 'Yes' : 'No' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</section>
@endsection
