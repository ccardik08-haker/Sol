@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <h1>Вход в систему</h1>
            <p class="muted">Используйте логин, номер телефона или адрес электронной почты.</p>

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="identifier">Логин, телефон или e-mail</label>
                    <input id="identifier" type="text" name="identifier" value="{{ old('identifier') }}"
                           autocomplete="username" required autofocus>
                </div>

                <div class="field" style="margin-top: 16px;">
                    <label for="password">Пароль</label>
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                </div>

                <label class="checkbox" style="margin-top: 16px;">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Запомнить меня
                </label>

                <button type="submit" class="btn">Войти</button>
            </form>

            <div class="auth-links">
                <a href="{{ route('password.forgot') }}">Забыли пароль?</a>
            </div>

            <div class="demo-hint">
                <strong>Тестовые аккаунты</strong><br>
                Администратор: <strong>isivanov</strong> / <strong>password</strong><br>
                Менеджер: <strong>papetrov</strong> / <strong>password</strong><br>
                Пользователь: <strong>asidorova</strong> / <strong>password</strong>
            </div>
        </div>
    </div>
@endsection
