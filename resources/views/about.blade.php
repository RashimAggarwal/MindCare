@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">About the project</p>
    <h1>A Laravel MVC platform for mental health self-assessment.</h1>
    <p>MindCare is designed for individuals who want a simple, respectful way to understand their mental health status and receive guidance for support.</p>
</section>

<section class="content-panel">
    <h2>Project Aim</h2>
    <p>To develop a PHP-based platform for individuals to self-assess their mental health status and receive actionable guidance for support. The system uses mental health screening principles to evaluate responses and provide users with a clear interpretation of their mental health status.</p>
    <p>It also offers recommendations and resources for seeking professional help if needed. The Laravel MVC structure keeps routing, controllers, models, migrations, and Blade views cleanly separated for easier development in VS Code.</p>
</section>

<section class="content-panel">
    <h2>Privacy and Safety Notice</h2>
    <p>MindCare uses password hashing, Laravel sessions, CSRF protection, authenticated dashboards, and optional anonymous assessment mode. Health-related answers should be treated as private educational data and should not replace medical advice, diagnosis, or emergency care.</p>
</section>
@endsection
