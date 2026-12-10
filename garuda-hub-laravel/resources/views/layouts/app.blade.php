<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Garuda-Hub</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 720px; margin: 2rem auto; padding: 0 1rem; }
        nav { display: flex; gap: 1rem; align-items: center; border-bottom: 1px solid #ccc; padding-bottom: .5rem; margin-bottom: 1.5rem; }
        input, select, textarea { display: block; width: 100%; margin: .25rem 0 1rem; padding: .5rem; box-sizing: border-box; }
        button { padding: .5rem 1rem; cursor: pointer; }
        .error { color: #b00020; }
        .success { color: #0a7a2f; }
    </style>
</head>
<body>
    <nav>
        <strong>Garuda-Hub</strong
        @auth
            <a href="{{ route('projects.index') }}">Proyek</a>
        @endauth
        @auth
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}" style="margin-left:auto">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @yield('content')
</body>
</html>