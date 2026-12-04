@extends('layouts.app')

@section('title', 'Управление заказами')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <h1 style="margin-bottom: 0;">Управление заказами</h1>
        <a href="{{ route('admin.orders.create') }}" class="btn">+ Новый заказ</a>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="filters admin-filters" style="margin-top: 22px;">
        <div class="field" style="grid-column: span 2;">
            <label for="q">Поиск по клиенту или номеру</label>
            <input id="q" type="text" name="q" value="{{ $filters['q'] ?? '' }}">
        </div>

        <div class="field">
            <label for="status">Статус</label>
            <select id="status" name="status">
                <option value="">Все статусы</option>
                @foreach(\App\Models\Order::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="date_from">Дата с</label>
            <input id="date_from" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
        </div>

        <div class="field">
            <label for="date_to">Дата по</label>
            <input id="date_to" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn">Найти</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-light">Сбросить</a>
        </div>
    </form>

    @if($orders->isEmpty())
        <div class="empty-state">
            <h2>Заказы не найдены</h2>
            <p>Измените параметры поиска или создайте новый заказ.</p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Номер</th>
                    <th>Дата</th>
                    <th>ФИО клиента</th>
                    <th>Позиций</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>№ {{ $order->id }}</td>
                        <td>{{ $order->order_date->format('d.m.Y') }}</td>
                        <td>
                            {{ $order->customer_name }}
                            @if($order->user)
                                <div class="muted" style="font-size: 12px;">аккаунт: {{ $order->user->login }}</div>
                            @endif
                        </td>
                        <td>{{ $order->items_count }}</td>
                        <td>{{ number_format((float) $order->total, 0, ',', ' ') }} ₽</td>
                        <td><span class="status {{ $order->status_class }}">{{ $order->status_label }}</span></td>
                        <td>
                            <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-small btn-light">Просмотр</a>

                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-small">Изменить</a>
                                @endif

                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                                      onsubmit="return confirm('Удалить заказ № {{ $order->id }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-small btn-danger">Удалить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['paginator' => $orders])
    @endif
@endsection
