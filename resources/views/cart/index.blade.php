@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
    <h1>Корзина</h1>

    @if(empty($items))
        <div class="empty-state">
            <h2>Корзина пуста</h2>
            <p>Добавьте товар из каталога, чтобы оформить заказ.</p>
            <a href="{{ route('catalog.index') }}" class="btn">Перейти в каталог</a>
        </div>
    @else
        <form action="{{ route('cart.update') }}" method="POST" id="cart-update-form">
            @csrf

            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>
                                <div class="cart-product">
                                    <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}">
                                    <div>
                                        <a href="{{ route('products.show', $item['product']) }}">{{ $item['product']->name }}</a>
                                        <div class="muted">Размер: {{ $item['size']->label }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ number_format((float) $item['product']->price, 0, ',', ' ') }} ₽</td>
                            <td>
                                <input class="qty-input" type="number"
                                       name="quantities[{{ $item['key'] }}]"
                                       value="{{ $item['quantity'] }}" min="0" max="{{ $item['available'] }}">
                                <div class="muted" style="font-size: 12px;">макс. {{ $item['available'] }}</div>
                            </td>
                            <td>{{ number_format($item['line_total'], 0, ',', ' ') }} ₽</td>
                            <td>
                                <button type="submit" form="remove-{{ $loop->index }}" class="btn btn-danger btn-small">
                                    Удалить
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="cart-summary">
                <span>Итого к оплате:</span>
                <span class="total">{{ number_format($total, 0, ',', ' ') }} ₽</span>
            </div>

            <div class="cart-actions">
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-light">Обновить количество</button>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline">Продолжить покупки</a>
                </div>
            </div>
        </form>

        @foreach($items as $item)
            <form id="remove-{{ $loop->index }}" action="{{ route('cart.remove') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="key" value="{{ $item['key'] }}">
            </form>
        @endforeach

        <form action="{{ route('cart.checkout') }}" method="POST" style="margin-top: 18px; text-align: right;">
            @csrf
            <button type="submit" class="btn">Оформить заказ</button>
        </form>
    @endif
@endsection
