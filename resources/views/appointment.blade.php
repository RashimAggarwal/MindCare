@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Counseling request</p>
    <h1>Ask for professional support.</h1>
    <p>Submit a counseling request that an admin or counselor can review from the admin panel.</p>
</section>

<section class="content-panel">
    @if (session('status'))
        <p class="notice">{{ session('status') }}</p>
    @endif
    <form class="mini-form stacked" action="{{ route('appointment.store') }}" method="post">
        @csrf
        <label class="field"><span>Name</span><input name="name" value="{{ old('name', $user->name ?? '') }}"></label>
        <label class="field"><span>Email</span><input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"></label>
        <label class="field"><span>Phone optional</span><input name="phone" value="{{ old('phone', $user->phone ?? '') }}"></label>
        <label class="field"><span>Preferred date</span><input type="date" name="preferred_date" value="{{ old('preferred_date') }}"></label>
        <label class="field"><span>Concern</span><textarea name="concern" rows="5" placeholder="Briefly describe what support you need">{{ old('concern') }}</textarea></label>
        <button class="button primary" type="submit">Submit Request</button>
    </form>
</section>
@endsection
