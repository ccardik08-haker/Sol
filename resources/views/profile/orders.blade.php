@extends('layouts.app')

@section('title', 'История заказов')

@section('content')
    <h1>История заказов</h1>

    <div class="profile-links">
        <a href="{{ route('profile.edit') }}" class="btn btn-light">Вернуться в профиль</a>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline">В каталог</a>
    </div>

    @if($orders->isEmpty())
        <div class="empty-state">
            <h2>Заказов пока нет</h2>
            <p>Оформите первый заказ из каталога.</p>
            <a href="{{ route('catalog.index') }}" class="btn">Перейти в каталог</a>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Номер</th>
                    <th>Дата заказа</th>
                    <th>Позиций</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>№ {{ $order->id }}</td>
                        <td>{{ $order->order_date->format('d.m.Y') }}</td>
                        <td>{{ $order->items_count }}</td>
                        <td>{{ number_format((float) $order->total, 0, ',', ' ') }} ₽</td>
                        <td><span class="status {{ $order->status_class }}">{{ $order->status_label }}</span></td>
                        <td><a href="{{ route('orders.show', $order) }}" class="btn btn-small btn-light">Открыть</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['paginator' => $orders])
    @endif
@endsection
