@extends('layouts.app')

@section('title', 'Заказ №'.$order->id)

@section('content')
    <div class="breadcrumbs">
        <a href="{{ route('profile.orders') }}">История заказов</a> / Заказ № {{ $order->id }}
    </div>

    <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <h1>Заказ № {{ $order->id }}</h1>
        <span class="status {{ $order->status_class }}">{{ $order->status_label }}</span>
    </div>

    <div class="order-summary">
        <div>
            <span>Дата заказа</span>
            <strong>{{ $order->order_date->format('d.m.Y') }}</strong>
        </div>
        <div>
            <span>ФИО клиента</span>
            <strong>{{ $order->customer_name }}</strong>
        </div>
        <div>
            <span>Позиций</span>
            <strong>{{ $order->items_count }}</strong>
        </div>
        <div>
            <span>Итоговая сумма</span>
            <strong>{{ number_format((float) $order->total, 0, ',', ' ') }} ₽</strong>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Товар</th>
                <th>Размер</th>
                <th>Количество</th>
                <th>Цена за единицу</th>
                <th>Сумма</th>
            </tr>
            </thead>
            <tbody>
            @foreach($order->items ?? [] as $item)
                <tr>
                    <td>
                        <a href="{{ route('products.show', $item['product_id']) }}">{{ $item['product_name'] }}</a>
                        <div class="muted">{{ $item['manufacturer'] }}</div>
                    </td>
                    <td>{{ $item['size_label'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ number_format((float) $item['unit_price'], 0, ',', ' ') }} ₽</td>
                    <td>{{ number_format((float) $item['total'], 0, ',', ' ') }} ₽</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="order-total">
        <span>Итого:</span>
        <strong>{{ number_format((float) $order->total, 0, ',', ' ') }} ₽</strong>
    </div>

    <div class="form-actions">
        <a href="{{ route('profile.orders') }}" class="btn btn-light">К истории заказов</a>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline">В каталог</a>
    </div>
@endsection
