@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="breadcrumbs">
        <a href="{{ route('catalog.index') }}">Каталог</a>
        / {{ $product->category->name }}
        / {{ $product->subcategory->name }}
        / {{ $product->name }}
    </div>

    <div class="product-detail">
        <div class="product-detail-image">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
        </div>

        <div class="product-detail-info">
            <h1>{{ $product->name }}</h1>

            <div class="detail-meta">
                <span>{{ $product->category->name }}</span>
                <span>{{ $product->subcategory->name }}</span>
                <span>Производство: {{ $product->manufacturer }}</span>
            </div>

            <div class="detail-price">{{ number_format((float) $product->price, 0, ',', ' ') }} ₽</div>

            <div class="detail-block">
                <h3>Описание</h3>
                <p>{{ $product->description }}</p>
            </div>

            <div class="detail-block">
                <h3>Состав</h3>
                <p>{{ $product->composition }}</p>
            </div>

            <div class="detail-block">
                <h3>Доступное количество</h3>
                <p>
                    Всего по модели:
                    <strong @class(['stock', 'stock-low' => $totalStock <= 3])>{{ $totalStock }} шт.</strong>
                    @if($totalStock <= 3)
                        <span class="muted">— товар подсвечен как заканчивающийся.</span>
                    @endif
                </p>
            </div>

            @auth
                <form action="{{ route('cart.add') }}" method="POST" class="add-form">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="field">
                        <label for="size_id">Размер</label>
                        <select id="size_id" name="size_id" required>
                            @foreach($stockItems as $stockItem)
                                <option value="{{ $stockItem['size_id'] }}"
                                        data-max="{{ $stockItem['quantity'] }}"
                                        @disabled($stockItem['quantity'] < 1)>
                                    {{ $stockItem['size_label'] }}
                                    — {{ $stockItem['quantity'] > 0 ? $stockItem['quantity'].' шт.' : 'нет в наличии' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="quantity">Количество</label>
                        <input id="quantity" type="number" name="quantity" value="1" min="1"
                               max="{{ $stockItems->first(fn ($item) => $item['quantity'] > 0)['quantity'] ?? 1 }}" required>
                    </div>

                    <button type="submit" class="btn" @disabled($totalStock < 1)>Добавить в корзину</button>
                    <a href="{{ route('cart.index') }}" class="btn btn-light">Перейти в корзину</a>
                </form>
            @else
                <div class="add-form">
                    <div>
                        <strong>Чтобы оформить заказ, войдите в систему.</strong>
                        <p class="muted" style="margin: 4px 0 0;">Просмотр каталога доступен без авторизации.</p>
                    </div>
                    <a href="{{ route('login') }}" class="btn">Войти</a>
                </div>
            @endauth

            <div class="size-table">
                <h2>Размерный ряд</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>Размер</th>
                            <th>Доступно для заказа</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($stockItems as $stockItem)
                            <tr>
                                <td>{{ $stockItem['size_label'] }}</td>
                                <td>
                                    @if($stockItem['quantity'] > 0)
                                        {{ $stockItem['quantity'] }} шт.
                                    @else
                                        <span class="muted">нет в наличии</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const size = document.getElementById('size_id');
            const quantity = document.getElementById('quantity');

            if (!size || !quantity) {
                return;
            }

            function updateLimit() {
                const selected = size.options[size.selectedIndex];
                const maximum = Number(selected?.dataset.max || 1);

                quantity.max = Math.max(1, maximum);

                if (Number(quantity.value) > maximum) {
                    quantity.value = Math.max(1, maximum);
                }
            }

            size.addEventListener('change', updateLimit);
            updateLimit();
        })();
    </script>
@endpush
