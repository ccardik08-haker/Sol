@extends('layouts.app')

@section('title', 'Каталог')

@section('content')
    <section class="hero">
        <div class="hero-text">
            <h1>Каталог обуви «Чудо Обувь»</h1>
            <p>Выберите модель и размер из актуального наличия. Для заказа войдите в личный кабинет.</p>
        </div>
        <img src="{{ asset('images/logo.png') }}" alt="Чудо Обувь" class="hero-logo">
    </section>

    @if($canFilter)
        <form method="GET" action="{{ route('catalog.index') }}" class="filters">
            <div class="field field-wide">
                <label for="q">Поиск</label>
                <input id="q" type="text" name="q" value="{{ $filters['q'] ?? '' }}"
                       placeholder="Название, описание или производство">
            </div>

            <div class="field">
                <label for="category_id">Категория</label>
                <select id="category_id" name="category_id">
                    <option value="">Все категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string)($filters['category_id'] ?? '') === (string)$category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="subcategory_id">Подкатегория</label>
                <select id="subcategory_id" name="subcategory_id">
                    <option value="">Все подкатегории</option>
                    @foreach($categories as $category)
                        @foreach($category->subcategories as $subcategory)
                            <option value="{{ $subcategory->id }}"
                                    data-category="{{ $category->id }}"
                                    @selected((string)($filters['subcategory_id'] ?? '') === (string)$subcategory->id)>
                                {{ $category->name }} — {{ $subcategory->name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="size_id">Размер</label>
                <select id="size_id" name="size_id">
                    <option value="">Любой размер</option>
                    @foreach($sizes as $size)
                        <option value="{{ $size->id }}" @selected((string)($filters['size_id'] ?? '') === (string)$size->id)>
                            {{ $size->label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="manufacturer">Производство</label>
                <select id="manufacturer" name="manufacturer">
                    <option value="">Все производители</option>
                    @foreach($manufacturers as $manufacturer)
                        <option value="{{ $manufacturer }}" @selected(($filters['manufacturer'] ?? '') === $manufacturer)>
                            {{ $manufacturer }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="price_min">Цена от, ₽</label>
                <input id="price_min" type="number" name="price_min" min="0" step="1"
                       value="{{ $filters['price_min'] ?? '' }}">
            </div>

            <div class="field">
                <label for="price_max">Цена до, ₽</label>
                <input id="price_max" type="number" name="price_max" min="0" step="1"
                       value="{{ $filters['price_max'] ?? '' }}">
            </div>

            <div class="field">
                <label for="sort">Сортировка</label>
                <select id="sort" name="sort">
                    <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>По названию (А–Я)</option>
                    <option value="name_desc" @selected(($filters['sort'] ?? '') === 'name_desc')>По названию (Я–А)</option>
                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Сначала дешевле</option>
                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Сначала дороже</option>
                    <option value="new" @selected(($filters['sort'] ?? '') === 'new')>Сначала новые</option>
                </select>
            </div>

            <div class="field checkbox">
                <input id="in_stock" type="checkbox" name="in_stock" value="1"
                       @checked(!empty($filters['in_stock']))>
                <label for="in_stock">Только в наличии</label>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn">Применить</button>
                <a href="{{ route('catalog.index') }}" class="btn btn-light">Сбросить</a>
            </div>
        </form>
    @else
        <div class="notice">
            Войдите в систему, чтобы использовать поиск, фильтрацию и сортировку товаров.
            <a href="{{ route('login') }}">Войти</a>
        </div>
    @endif

    <div class="catalog-head">
        <h2>Товары</h2>
        <span>Найдено моделей: {{ $products->total() }}</span>
    </div>

    <div class="product-grid">
        @forelse($products as $product)
            <article @class(['product-card', 'low-stock' => $product->is_low_stock])>
                <a href="{{ route('products.show', $product) }}" class="product-image">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                </a>

                <div class="product-body">
                    <div class="product-meta">
                        {{ $product->category->name }} / {{ $product->subcategory->name }}
                    </div>

                    <h3>
                        <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                    </h3>

                    <div class="manufacturer">Производство: {{ $product->manufacturer }}</div>

                    <div class="product-footer">
                        <strong>{{ number_format((float) $product->price, 0, ',', ' ') }} ₽</strong>
                        <span @class(['stock', 'stock-low' => $product->is_low_stock])>
                            В наличии: {{ $product->total_stock }}
                        </span>
                    </div>

                    <a href="{{ route('products.show', $product) }}" class="btn btn-small">Подробнее</a>
                </div>
            </article>
        @empty
            <div class="empty-state" style="grid-column: 1 / -1;">
                <h2>Товары не найдены</h2>
                <p>Измените условия поиска или сбросьте фильтры.</p>
                <a href="{{ route('catalog.index') }}" class="btn">Сбросить фильтры</a>
            </div>
        @endforelse
    </div>

    @include('partials.pagination', ['paginator' => $products])
@endsection

@push('scripts')
    <script>
        (function () {
            const category = document.getElementById('category_id');
            const subcategory = document.getElementById('subcategory_id');

            if (!category || !subcategory) {
                return;
            }

            const options = Array.from(subcategory.querySelectorAll('option[data-category]'));

            function filterSubcategories() {
                const selectedCategory = category.value;
                let selectedIsVisible = subcategory.value === '';

                options.forEach(function (option) {
                    const visible = selectedCategory === '' || option.dataset.category === selectedCategory;
                    option.hidden = !visible;
                    option.disabled = !visible;

                    if (visible && option.value === subcategory.value) {
                        selectedIsVisible = true;
                    }
                });

                if (!selectedIsVisible) {
                    subcategory.value = '';
                }
            }

            category.addEventListener('change', filterSubcategories);
            filterSubcategories();
        })();
    </script>
@endpush
