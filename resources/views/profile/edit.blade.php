@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
    <h1>Личный кабинет</h1>

    <div class="profile-links">
        <a href="{{ route('profile.orders') }}" class="btn btn-light">История заказов</a>
        <a href="{{ route('cart.index') }}" class="btn btn-outline">Корзина</a>
        @if(auth()->user()->isStaff())
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">Управление заказами</a>
        @endif
    </div>

    <div class="profile-grid">
        <div class="profile-card">
            <h2>Личные данные</h2>

            <p class="muted">
                Роль: <strong>{{ $user->role->name }}</strong><br>
                ФИО: <strong>{{ $user->full_name }}</strong>
            </p>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="field">
                        <label for="last_name">Фамилия</label>
                        <input id="last_name" type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                    </div>

                    <div class="field">
                        <label for="first_name">Имя</label>
                        <input id="first_name" type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                    </div>

                    <div class="field">
                        <label for="middle_name">Отчество</label>
                        <input id="middle_name" type="text" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}">
                    </div>

                    <div class="field">
                        <label for="login">Логин</label>
                        <input id="login" type="text" name="login" value="{{ old('login', $user->login) }}" required>
                    </div>

                    <div class="field">
                        <label for="email">E-mail</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}">
                    </div>

                    <div class="field">
                        <label for="phone">Телефон</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+7...">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Сохранить данные</button>
                </div>
            </form>
        </div>

        <div class="profile-card">
            <h2>Смена пароля</h2>

            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="field">
                    <label for="current_password">Текущий пароль</label>
                    <input id="current_password" type="password" name="current_password" required>
                </div>

                <div class="field" style="margin-top: 16px;">
                    <label for="new_password">Новый пароль</label>
                    <input id="new_password" type="password" name="password" minlength="6" required>
                </div>

                <div class="field" style="margin-top: 16px;">
                    <label for="password_confirmation">Повторите новый пароль</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" minlength="6" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Изменить пароль</button>
                </div>
            </form>

            <div class="demo-hint">
                Если пароль забыт, выйдите из системы и используйте восстановление пароля на странице входа.
            </div>
        </div>
    </div>
@endsection
