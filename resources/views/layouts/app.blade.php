<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Каталог') — Чудо Обувь</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('catalog.index') }}" class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Логотип Чудо Обувь" class="logo">
            <span class="brand-text">
                <strong>Чудо Обувь</strong>
                <small>магазин обуви</small>
            </span>
        </a>

        <nav class="main-nav">
            <a href="{{ route('catalog.index') }}">Каталог</a>

            @auth
                <a href="{{ route('cart.index') }}">
                    Корзина
                    @if(count(session('cart', [])) > 0)
                        <span class="nav-badge">{{ count(session('cart', [])) }}</span>
                    @endif
                </a>

                @if(auth()->user()->isStaff())
                    <a href="{{ route('admin.orders.index') }}">Заказы</a>
                @endif

                <a href="{{ route('profile.edit') }}">Профиль</a>

                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="link-button">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-small">Войти</a>
            @endauth
        </nav>
    </div>
</header>

<main class="container page">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <span>© {{ date('Y') }} Торговая компания «Чудо Обувь»</span>
        <span>Взаиморасчёты осуществляются в рублях</span>
    </div>
</footer>

@stack('scripts')
</body>
</html>
