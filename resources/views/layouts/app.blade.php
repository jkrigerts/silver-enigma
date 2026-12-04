<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Atradumi') · Atradumi</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="brand" href="{{ route('items.index') }}">
                <span class="brand__mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></svg>
                </span>
                <span class="brand__text">
                    <strong>Atradumi</strong>
                    <small>Skolas atrasto mantu saraksts</small>
                </span>
            </a>
            <nav class="site-nav" aria-label="Galvenā navigācija">
                <a href="{{ route('items.index') }}" @class(['is-active' => request()->routeIs('items.index')])>Visi priekšmeti</a>
                <a href="{{ route('items.print') }}" target="_blank">Drukāt sarakstu</a>
                <a class="button button--primary" href="{{ route('items.create') }}">Pievienot</a>
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Mainīt gaišo un tumšo režīmu">
                    <span aria-hidden="true">◐</span>
                </button>
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('status'))
            <p class="flash" role="status">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">© 2024 Atradumi · Ja atpazīsti savu mantu, vērsies skolas lietvedībā.</div>
    </footer>
</body>
</html>
