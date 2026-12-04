@extends('layouts.app')

@section('title', 'Новый пароль')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <h1>Новый пароль</h1>
            <p class="muted">Введите код подтверждения и новый пароль.</p>

            @if(session('demo_code'))
                <div class="alert alert-info">
                    Код подтверждения для демонстрации: <strong>{{ session('demo_code') }}</strong>
                    <br><small>В реальной системе код отправляется на e-mail или телефон.</small>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="code">Код подтверждения</label>
                    <input id="code" type="text" name="code" inputmode="numeric" maxlength="6" value="{{ old('code') }}" required>
                </div>

                <div class="field" style="margin-top: 16px;">
                    <label for="password">Новый пароль</label>
                    <input id="password" type="password" name="password" minlength="6" required>
                </div>

                <div class="field" style="margin-top: 16px;">
                    <label for="password_confirmation">Повторите пароль</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" minlength="6" required>
                </div>

                <button type="submit" class="btn">Сохранить пароль</button>
            </form>

            <div class="auth-links">
                <a href="{{ route('password.forgot') }}">Запросить код заново</a>
            </div>
        </div>
    </div>
@endsection
