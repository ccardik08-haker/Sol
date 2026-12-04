@extends('layouts.app')

@section('title', 'Страница не найдена')

@section('content')
    <div class="empty-state">
        <h1>404 — Страница не найдена</h1>
        <p>Запрошенная страница не существует или была удалена.</p>
        <a href="{{ route('catalog.index') }}" class="btn">Вернуться в каталог</a>
    </div>
@endsection
