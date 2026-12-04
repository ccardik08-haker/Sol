@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <div class="empty-state">
        <h1>403 — Доступ запрещён</h1>
        <p>У вашей роли нет прав на выполнение этого действия.</p>
        <a href="{{ route('catalog.index') }}" class="btn">Вернуться в каталог</a>
    </div>
@endsection
