<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'MindCare' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v={{ filemtime(public_path('assets/css/app.css')) }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="MindCare home">
            <span class="brand-mark">M</span>
            <span>MindCare</span>
        </a>
        <nav class="nav" aria-label="Primary navigation">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('assessment.create') }}">Assessment</a>
            <a href="{{ route('resources') }}">Resources</a>
            <a href="{{ route('about') }}">About</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                @if (Auth::user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
            @endauth
        </nav>
        @auth
            <form class="header-actions" action="{{ route('logout') }}" method="post">
                @csrf
                <a class="login-link" href="{{ route('profile') }}">{{ Auth::user()->name }}</a>
                <button class="header-action" type="submit">Logout</button>
            </form>
        @else
            <div class="header-actions">
                <a class="login-link" href="{{ route('login') }}">Login</a>
                <a class="header-action" href="{{ route('signup') }}">Sign Up</a>
            </div>
        @endauth
    </header>

    <main>
        @yield('content')
    </main>

    <aside class="floating-chat" aria-label="MindCare chatbot">
        <button class="chat-launcher" type="button" aria-expanded="false" aria-controls="chatPanel">
            <img src="{{ asset('assets/img/robot.svg') }}" alt="MindCare robot assistant">
            <span>Ask me</span>
        </button>
        <section id="chatPanel" class="chat-panel" hidden>
            <div class="chat-panel-head">
                <div>
                    <span>MindCare AI Guide</span>
                    <strong>Online support</strong>
                </div>
                <button class="chat-close" type="button" aria-label="Close chatbot">×</button>
            </div>
            <div id="chatMessages" class="chat-messages" aria-live="polite">
                <div class="chat-bubble bot">Hi, I am your MindCare guide. Ask me about stress, anxiety, sleep, assessments, mood tracking, or emergency support.</div>
            </div>
            <form id="chatForm" class="chat-form">
                @csrf
                <input id="chatMessage" name="message" placeholder="Ask anything...">
                <button class="button primary" type="submit">Send</button>
            </form>
        </section>
    </aside>

    <footer class="site-footer">
        <div>
            <strong>MindCare</strong>
            <p>Self-identifying mental health status and guidance for support.</p>
        </div>
        <p class="disclaimer">This platform is educational and does not replace diagnosis or professional medical care.</p>
    </footer>

    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
</body>
</html>
