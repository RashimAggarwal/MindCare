@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Admin</p>
    <h1>Manage articles and resources.</h1>
</section>
<section class="dashboard-grid">
    <form class="content-panel" action="{{ route('admin.resources.store') }}" method="post">
        @csrf
        <h2>Add Resource</h2>
        @if (session('status'))<p class="notice">{{ session('status') }}</p>@endif
        <label class="field"><span>Title</span><input name="title"></label>
        <label class="field"><span>Category</span><input name="category" placeholder="Anxiety, Depression, Sleep"></label>
        <label class="field"><span>Summary</span><textarea name="summary" rows="3"></textarea></label>
        <label class="field"><span>Content</span><textarea name="content" rows="5"></textarea></label>
        <label class="field"><span>Video URL optional</span><input name="video_url"></label>
        <button class="button primary" type="submit">Add Resource</button>
    </form>
    <div class="content-panel wide">
        <h2>Current Resources</h2>
        <div class="feature-grid">
            @foreach ($articles as $article)
                <article class="feature-card">
                    <span class="icon">{{ strtoupper(substr($article->category, 0, 2)) }}</span>
                    <h3>{{ $article->title }}</h3>
                    <p>{{ $article->summary }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
