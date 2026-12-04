@extends('layouts.app')

@section('title', 'Восстановление пароля')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <h1>Восстановление пароля</h1>
            <p class="muted">Укажите логин, телефон или e-mail, которые есть в списке пользователей.</p>

            <form action="{{ route('password.email') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="identifier">Логин, телефон или e-mail</label>
                    <input id="identifier" type="text" name="identifier" value="{{ old('identifier') }}" required autofocus>
                </div>

                <button type="submit" class="btn">Получить код</button>
            </form>

            <div class="auth-links">
                <a href="{{ route('login') }}">Вернуться ко входу</a>
            </div>

            <div class="demo-hint">
                В учебном проекте почтовый сервер не настроен, поэтому код подтверждения будет показан на следующем экране.
            </div>
        </div>
    </div>
@endsection
