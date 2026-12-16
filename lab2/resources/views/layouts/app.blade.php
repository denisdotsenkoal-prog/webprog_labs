<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Оселя') — Оселя</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="page page--{{ config('catalog.theme') }}">
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="{{ route('home') }}">Оселя</a>
            <nav class="nav" aria-label="Головна навігація">
                <a class="nav__link {{ request()->routeIs('home') ? 'nav__link--active' : '' }}" href="{{ route('home') }}">Головна</a>
                <a class="nav__link {{ request()->routeIs('catalog.*') ? 'nav__link--active' : '' }}" href="{{ route('catalog.index') }}">Каталог</a>
            </nav>
            <x-notification-center />
        </div>
    </header>

    <main class="main">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer__inner">
            <p class="footer__text">Лабораторна робота 2 · Вебпрограмування · ЗНУ</p>
            <p class="footer__text">{{ config('catalog.student.name') }}, група {{ config('catalog.student.group') }}</p>
            <p class="footer__text">Варіант {{ config('catalog.variant') }} · тема {{ config('catalog.theme') }}</p>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
