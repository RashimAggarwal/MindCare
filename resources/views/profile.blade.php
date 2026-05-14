@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Profile</p>
    <h1>Manage your account and privacy details.</h1>
    <p>Keep your basic profile current and update your password securely.</p>
</section>

<section class="dashboard-grid">
    <form class="content-panel" action="{{ route('profile.update') }}" method="post">
        @csrf
        @method('PUT')
        <h2>Profile Details</h2>
        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif
        <label class="field"><span>Name</span><input name="name" value="{{ old('name', $user->name) }}"></label>
        <label class="field"><span>Age</span><input type="number" name="age" value="{{ old('age', $user->age) }}"></label>
        <label class="field"><span>Gender</span><input name="gender" value="{{ old('gender', $user->gender) }}"></label>
        <label class="field"><span>Phone</span><input name="phone" value="{{ old('phone', $user->phone) }}"></label>
        <button class="button primary" type="submit">Update Profile</button>
    </form>

    <form class="content-panel" action="{{ route('profile.password') }}" method="post">
        @csrf
        @method('PUT')
        <h2>Change Password</h2>
        <label class="field"><span>Current password</span><input type="password" name="current_password"></label>
        <label class="field"><span>New password</span><input type="password" name="password"></label>
        <label class="field"><span>Confirm password</span><input type="password" name="password_confirmation"></label>
        <button class="button primary" type="submit">Update Password</button>
    </form>
</section>
@endsection
