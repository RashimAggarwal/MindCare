@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Admin</p>
    <h1>Manage assessment questions.</h1>
</section>
<section class="dashboard-grid">
    <form class="content-panel" action="{{ route('admin.questions.store') }}" method="post">
        @csrf
        <h2>Add Question</h2>
        @if (session('status'))<p class="notice">{{ session('status') }}</p>@endif
        <label class="field"><span>Category</span><select name="category"><option value="depression">Depression</option><option value="anxiety">Anxiety</option><option value="stress">Stress</option></select></label>
        <label class="field"><span>Question</span><textarea name="question_text" rows="4"></textarea></label>
        <label class="field"><span>Sort order</span><input type="number" name="sort_order" value="0"></label>
        <button class="button primary" type="submit">Add Question</button>
    </form>
    <div class="content-panel wide">
        <h2>Question Bank</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Category</th><th>Question</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach ($questions as $question)
                        <tr>
                            <td>{{ ucfirst($question->category) }}</td>
                            <td>{{ $question->question_text }}</td>
                            <td>{{ $question->is_active ? 'Active' : 'Hidden' }}</td>
                            <td>
                                <form action="{{ route('admin.questions.toggle', $question) }}" method="post">
                                    @csrf @method('PATCH')
                                    <button class="button secondary" type="submit">Toggle</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
