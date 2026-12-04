# HTML и CSS: самые сложные места

Этот документ разбирает вёрстку и JavaScript, которые сложнее всего понять при первом чтении. Сначала — простое объяснение, потом — код с построчными комментариями.

> **Как читать комментарии.**
> - `{{-- ← ... --}}` — пояснение в Blade;
> - `/* ← ... */` — пояснение в CSS;
> - `// ← ...` — пояснение в JavaScript;
> - `<!-- ← ... -->` — пояснение в HTML.
>
> Всё, что стоит после стрелки `←`, — объяснение для человека. В реальных файлах проекта этих комментариев может не быть: код работает и без них.

---

## 1. Общий layout

**Простыми словами:** `layouts/app.blade.php` — это рамка, в которую вставляется содержимое каждой страницы. Шапка и подвал одинаковые, а середина меняется.

Файл: `resources/views/layouts/app.blade.php`.

```blade
<!DOCTYPE html>
<html lang="ru">                                                {{-- ← язык страницы --}}
<head>
    <meta charset="UTF-8">                                      {{-- ← кодировка: русский текст без «кракозябр» --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> {{-- ← правильная ширина на телефоне --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">       {{-- ← токен для защиты форм --}}
    <title>@yield('title', 'Каталог') — Чудо Обувь</title>      {{-- ← заголовок вкладки --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}">         {{-- ← иконка сайта --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">   {{-- ← все стили проекта --}}
</head>
<body>
```

`@yield('title', 'Каталог')` означает: «вставь сюда то, что страница положила в секцию `title`; если ничего не положила — напиши “Каталог”».

### 1.1. Шапка

```blade
<header class="site-header">                                    {{-- ← липкая шапка сверху --}}
    <div class="container header-inner">                        {{-- ← ограничиваем ширину и выравниваем --}}
        <a href="{{ route('catalog.index') }}" class="brand">   {{-- ← логотип ведёт на каталог --}}
            <img src="{{ asset('images/logo.png') }}" alt="Логотип Чудо Обувь" class="logo">
            <span class="brand-text">
                <strong>Чудо Обувь</strong>                     {{-- ← название --}}
                <small>магазин обуви</small>                    {{-- ← подпись --}}
            </span>
        </a>

        <nav class="main-nav">                                  {{-- ← меню --}}
            ...
        </nav>
    </div>
</header>
```

Логотип и текст — одна ссылка. Это удобнее: пользователь может нажать на любую часть и вернуться в каталог.

Навигация зависит от того, вошёл человек или нет:

```blade
@auth                                                           {{-- ← пользователь авторизован --}}
    <a href="{{ route('cart.index') }}">                        {{-- ← ссылка на корзину --}}
        Корзина
        @if(count(session('cart', [])) > 0)                     {{-- ← в корзине есть позиции --}}
            <span class="nav-badge">{{ count(session('cart', [])) }}</span> {{-- ← счётчик --}}
        @endif
    </a>

    @if(auth()->user()->isStaff())                              {{-- ← админ или менеджер --}}
        <a href="{{ route('admin.orders.index') }}">Заказы</a>  {{-- ← ссылка на управление --}}
    @endif

    <a href="{{ route('profile.edit') }}">Профиль</a>

    <form action="{{ route('logout') }}" method="POST" class="logout-form"> {{-- ← выход через POST --}}
        @csrf                                                   {{-- ← обязательный токен --}}
        <button type="submit" class="link-button">Выйти</button>{{-- ← кнопка выглядит как ссылка --}}
    </form>
@else                                                           {{-- ← гость --}}
    <a href="{{ route('login') }}" class="btn btn-small">Войти</a>
@endauth
```

Почему выход — форма, а не ссылка: изменение состояния должно идти через POST с CSRF-токеном. Так безопаснее.

### 1.2. Сообщения

```blade
@if(session('success'))                                         {{-- ← действие выполнено --}}
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))                                           {{-- ← действие не выполнено --}}
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

@if($errors->any())                                             {{-- ← ошибки валидации --}}
    <div class="alert alert-error">
        <ul class="error-list">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>                           {{-- ← каждая ошибка отдельным пунктом --}}
            @endforeach
        </ul>
    </div>
@endif
```

`$errors` Laravel передаёт во все шаблоны автоматически. Подключать его вручную не нужно.

### 1.3. Подвал и прижатие к низу

**Простыми словами:** если контента мало, подвал всё равно должен быть внизу экрана, а не посередине.

```css
body {
    min-height: 100vh;                                          /* ← минимум на весь экран */
    margin: 0;
    display: flex;                                              /* ← включаем flex-раскладку */
    flex-direction: column;                                     /* ← элементы идут сверху вниз */
}

.page {
    flex: 1 0 auto;                                             /* ← основная часть растягивается */
}

.site-footer {
    flex: 0 0 auto;                                             /* ← подвал не сжимается */
}
```

Схема работает так: `body` — колонка, `main` забирает всё свободное место, подвал остаётся внизу.

---

## 2. Каталог: фильтры

**Простыми словами:** форма фильтров показывается только авторизованным. Для гостя вместо неё выводится подсказка.

Файл: `resources/views/catalog/index.blade.php`.

### 2.1. Условие показа

```blade
@if($canFilter)                                                 {{-- ← true только после входа --}}
    <form method="GET" action="{{ route('catalog.index') }}" class="filters"> {{-- ← GET: фильтры видны в URL --}}
        ...
    </form>
@else                                                           {{-- ← гость --}}
    <div class="notice">
        Войдите в систему, чтобы использовать поиск, фильтрацию и сортировку товаров.
        <a href="{{ route('login') }}">Войти</a>
    </div>
@endif
```

`$canFilter` приходит из контроллера. Это не просто скрытие формы: сервер тоже не применяет фильтры для гостя.

### 2.2. Сетка фильтров

```css
.filters {
    display: grid;                                              /* ← включаем сетку */
    grid-template-columns: repeat(6, minmax(0, 1fr));           /* ← 6 равных колонок */
    gap: 14px;                                                  /* ← расстояние между полями */
    padding: 22px;                                              /* ← внутренние отступы */
    border: 1px solid var(--border);                            /* ← тонкая рамка */
    border-radius: 16px;                                        /* ← скругление */
    background: #fbfffd;                                        /* ← почти белый фон */
}

.filters .field-wide {
    grid-column: span 2;                                        /* ← поиск занимает 2 колонки */
}

.filter-actions {
    display: flex;
    align-items: flex-end;                                      /* ← кнопки прижаты к низу */
    gap: 10px;
}
```

`align-items: flex-end` нужен потому, что у полей есть подписи разной высоты. Кнопки выравниваются по нижнему краю и не «прыгают».

Адаптивность:

```css
@media (max-width: 1000px) {                                    /* ← планшет */
    .filters {
        grid-template-columns: repeat(3, minmax(0, 1fr));       /* ← 3 колонки */
    }

    .filters .field-wide {
        grid-column: span 1;                                    /* ← поиск больше не широкий */
    }
}

@media (max-width: 720px) {                                     /* ← небольшой планшет */
    .filters {
        grid-template-columns: repeat(2, minmax(0, 1fr));       /* ← 2 колонки */
    }
}

@media (max-width: 480px) {                                     /* ← телефон */
    .filters {
        grid-template-columns: 1fr;                             /* ← 1 колонка */
    }
}
```

### 2.3. Связь категории и подкатегории

**Простыми словами:** когда пользователь выбирает категорию, в списке подкатегорий остаются только её подкатегории.

У каждой подкатегории в HTML есть `data-category` — id её категории:

```blade
<option value="{{ $subcategory->id }}"
        data-category="{{ $category->id }}"                     {{-- ← к какой категории относится --}}
        @selected((string)($filters['subcategory_id'] ?? '') === (string)$subcategory->id)> {{-- ← восстановить выбор --}}
    {{ $category->name }} — {{ $subcategory->name }}
</option>
```

JavaScript:

```js
(function () {                                                  // ← обёртка, чтобы не засорять глобальные переменные
    const category = document.getElementById('category_id');    // ← select категории
    const subcategory = document.getElementById('subcategory_id'); // ← select подкатегории

    if (!category || !subcategory) {                            // ← если формы нет (гость)
        return;                                                 // ← просто выходим
    }

    const options = Array.from(subcategory.querySelectorAll('option[data-category]')); // ← все подкатегории

    function filterSubcategories() {
        const selectedCategory = category.value;                // ← выбранная категория
        let selectedIsVisible = subcategory.value === '';       // ← пустой выбор всегда виден

        options.forEach(function (option) {
            const visible = selectedCategory === '' || option.dataset.category === selectedCategory; // ← подходит?
            option.hidden = !visible;                            // ← скрыть визуально
            option.disabled = !visible;                          // ← и запретить отправку

            if (visible && option.value === subcategory.value) {
                selectedIsVisible = true;                        // ← текущий выбор остался видимым
            }
        });

        if (!selectedIsVisible) {
            subcategory.value = '';                              // ← сбросить невидимый выбор
        }
    }

    category.addEventListener('change', filterSubcategories);    // ← реакция на смену категории
    filterSubcategories();                                       // ← сразу привести список в порядок
})();
```

Почему недостаточно `hidden`: скрытый `<option>` всё равно может отправиться на сервер. Поэтому добавляется `disabled`.

---

## 3. Карточка товара и подсветка остатка

**Простыми словами:** карточка показывает фото, категорию, название, производителя, цену и остаток. Если остаток ≤ 3, вся карточка становится красной.

### 3.1. Разметка

```blade
<article @class(['product-card', 'low-stock' => $product->is_low_stock])> {{-- ← класс low-stock при остатке ≤ 3 --}}
    <a href="{{ route('products.show', $product) }}" class="product-image">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"> {{-- ← lazy: грузить при прокрутке --}}
    </a>

    <div class="product-body">
        <div class="product-meta">
            {{ $product->category->name }} / {{ $product->subcategory->name }} {{-- ← категория и подкатегория --}}
        </div>

        <h3>
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </h3>

        <div class="manufacturer">Производство: {{ $product->manufacturer }}</div>

        <div class="product-footer">
            <strong>{{ number_format((float) $product->price, 0, ',', ' ') }} ₽</strong> {{-- ← цена с пробелами --}}
            <span @class(['stock', 'stock-low' => $product->is_low_stock])>
                В наличии: {{ $product->total_stock }}             {{-- ← сумма остатков --}}
            </span>
        </div>

        <a href="{{ route('products.show', $product) }}" class="btn btn-small">Подробнее</a>
    </div>
</article>
```

`@class([...])` добавляет класс только при истинном условии. Это компактнее, чем писать тернарный оператор внутри `class="..."`.

### 3.2. CSS карточки

```css
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); /* ← колонки сами подстраиваются, минимум 250px */
    gap: 22px;
}

.product-card {
    overflow: hidden;                                           /* ← скругляем без вылезания картинки */
    display: flex;
    flex-direction: column;                                     /* ← содержимое сверху вниз */
    border: 1px solid var(--border);
    border-radius: 16px;
    background: var(--white);
    box-shadow: var(--shadow);
    transition: transform 0.16s ease, box-shadow 0.16s ease;    /* ← плавный подъём */
}

.product-card:hover {
    transform: translateY(-3px);                                /* ← карточка чуть поднимается */
    box-shadow: 0 16px 36px rgba(35, 48, 46, 0.13);            /* ← тень становится глубже */
}
```

`auto-fill` + `minmax(250px, 1fr)` — сетка сама решает, сколько колонок поместится.

Чтобы цена и кнопка были внизу даже у карточек разной высоты:

```css
.product-body {
    display: flex;
    flex: 1;                                                    /* ← тело занимает всё свободное место */
    flex-direction: column;
    gap: 9px;
    padding: 18px;
}

.product-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;                             /* ← цена слева, остаток справа */
    gap: 10px;
    margin-top: auto;                                           /* ← прижимаем блок к низу */
    padding-top: 8px;
}
```

### 3.3. Красная подсветка

**Требование ТЗ:** если суммарный остаток ≤ 3, фон карточки — `#ff8080`.

```css
:root {
    --low-stock: #ff8080;                                       /* ← цвет подсветки */
}

.product-card.low-stock {
    background: var(--low-stock);                               /* ← красный фон карточки */
    border-color: #e06060;                                      /* ← рамка чуть темнее */
}

.product-card.low-stock .product-body {
    background: var(--low-stock);                               /* ← красный фон текстовой части */
}

.product-card.low-stock .product-meta,
.product-card.low-stock .manufacturer {
    color: #611d1d;                                             /* ← тёмный текст для контраста */
}

.product-card.low-stock h3 a,
.product-card.low-stock .product-footer strong {
    color: #3e1111;                                             /* ← ещё темнее для названия и цены */
}
```

Плашка остатка:

```css
.stock {
    padding: 3px 9px;
    border-radius: 999px;                                       /* ← овальная плашка */
    background: var(--secondary);                               /* ← мятный фон */
    color: #2b6357;
    font-size: 13px;
    white-space: nowrap;                                        /* ← не переносить текст */
}

.stock-low {
    background: #ffe1e1;                                        /* ← светлый фон для «мало осталось» */
    color: #9a2929;
}
```

---

## 4. Страница товара: размер и количество

**Простыми словами:** у каждого размера известен остаток. При выборе размера поле количества автоматически получает правильный максимум.

Файл: `resources/views/catalog/show.blade.php`.

### 4.1. Select размеров

```blade
<select id="size_id" name="size_id" required>
    @foreach($stockItems as $stockItem)
        <option value="{{ $stockItem['size_id'] }}"
                data-max="{{ $stockItem['quantity'] }}"         {{-- ← сколько штук этого размера --}}
                @disabled($stockItem['quantity'] < 1)>           {{-- ← нулевой остаток нельзя выбрать --}}
            {{ $stockItem['size_label'] }}
            — {{ $stockItem['quantity'] > 0 ? $stockItem['quantity'].' шт.' : 'нет в наличии' }}
        </option>
    @endforeach
    {{-- ← $stockItems — массив из CatalogController, а не Eloquent-модели --}}
</select>
```

### 4.2. Ограничение количества

```blade
<input id="quantity" type="number" name="quantity" value="1" min="1"
       max="{{ $stockItems->first(fn ($item) => $item['quantity'] > 0)['quantity'] ?? 1 }}" required>
       {{-- ← максимум = остаток первого доступного размера; если нет — 1 --}}
```

JavaScript:

```js
(function () {
    const size = document.getElementById('size_id');           // ← select размера
    const quantity = document.getElementById('quantity');      // ← поле количества

    if (!size || !quantity) {                                  // ← формы может не быть
        return;
    }

    function updateLimit() {
        const selected = size.options[size.selectedIndex];     // ← выбранный <option>
        const maximum = Number(selected?.dataset.max || 1);    // ← читаем data-max

        quantity.max = Math.max(1, maximum);                   // ← обновляем max у input
        quantity.value = Math.min(Number(quantity.value), quantity.max); // ← не даём превысить

        if (Number(quantity.value) < 1) {
            quantity.value = 1;                                // ← минимум 1
        }
    }

    size.addEventListener('change', updateLimit);              // ← при смене размера
    updateLimit();                                             // ← и сразу при загрузке
})();
```

Это только удобство для пользователя. Сервер всё равно проверит остаток в `CartController@add` и при оформлении заказа.

---

## 5. Корзина: обновление всех строк и удаление одной

**Простыми словами:** в одной таблице есть поля количества и кнопки «Удалить». Нельзя вложить одну форму в другую, поэтому кнопка удаления через атрибут `form` отправляет отдельную скрытую форму.

Файл: `resources/views/cart/index.blade.php`.

### 5.1. Основная форма обновления

```blade
<form action="{{ route('cart.update') }}" method="POST" id="cart-update-form"> {{-- ← одна форма на всю таблицу --}}
    @csrf                                                       {{-- ← защита формы --}}

    <div class="table-wrap">
        <table>
            ...
            <input class="qty-input" type="number"
                   name="quantities[{{ $item['key'] }}]"            {{-- ← имя вида quantities[25:41] --}}
                   value="{{ $item['quantity'] }}" min="0" max="{{ $item['available'] }}"> {{-- ← не больше остатка --}}
            ...
        </table>
    </div>

    <button type="submit" class="btn btn-light">Обновить количество</button>
</form>
```

Все поля называются `quantities[product_id:size_id]`. Контроллер получает готовый массив и обновляет всё за один запрос.

### 5.2. Кнопка удаления внутри формы обновления

```blade
<button type="submit" form="remove-{{ $loop->index }}" class="btn btn-danger btn-small">
    Удалить
</button>
{{-- ← атрибут form говорит: отправить не эту форму, а форму с id="remove-0" --}}
```

Кнопка физически находится внутри формы обновления, но благодаря `form="remove-0"` отправляет другую форму.

### 5.3. Скрытые формы удаления

```blade
@foreach($items as $item)
    <form id="remove-{{ $loop->index }}" action="{{ route('cart.remove') }}" method="POST" class="hidden">
        @csrf                                                   {{-- ← токен обязателен --}}
        <input type="hidden" name="key" value="{{ $item['key'] }}"> {{-- ← какую позицию удалить --}}
    </form>
@endforeach
```

Формы стоят после таблицы, вне её. Класс `.hidden`:

```css
.hidden {
    display: none;                                              /* ← форма не видна, но работает */
}
```

### 5.4. Оформление заказа отдельной формой

```blade
<form action="{{ route('cart.checkout') }}" method="POST" style="margin-top: 18px; text-align: right;">
    @csrf                                                       {{-- ← отдельное действие --}}
    <button type="submit" class="btn">Оформить заказ</button>
</form>
```

Это отдельная форма, потому что оформление не должно отправлять количества из корзины.

### 5.5. Итог

```css
.cart-summary {
    display: flex;
    align-items: center;
    justify-content: flex-end;                                  /* ← итог справа */
    gap: 20px;
    margin-top: 22px;
    padding: 18px 22px;
    border-radius: 14px;
    background: var(--secondary);                               /* ← мятный блок */
}

.cart-summary .total {
    font-size: 26px;                                            /* ← крупная сумма */
    font-weight: 700;
}
```

На телефоне блок перестраивается в колонку:

```css
@media (max-width: 720px) {
    .cart-actions,
    .cart-summary {
        justify-content: flex-start;
        flex-direction: column;                                 /* ← элементы друг под другом */
        align-items: stretch;                                   /* ← на всю ширину */
    }
}
```

---

## 6. Админская форма заказа: самое сложное место

**Простыми словами:** форма умеет создавать и редактировать заказ. Строки можно добавлять и удалять. Список размеров зависит от товара. Цена и сумма пересчитываются сразу.

Файл: `resources/views/admin/orders/_form.blade.php`. Он один для создания и редактирования.

### 6.1. Подготовка данных в `@php`

```blade
@php
    $editing = isset($order) && $order;                         // ← редактируем существующий заказ?
    $formAction = $editing
        ? route('admin.orders.update', $order)                  // ← PUT-адрес
        : route('admin.orders.store');                          // ← POST-адрес

    $initialRows = old('items');                                // ← данные после ошибки валидации

    if ($initialRows === null) {                                // ← ошибки не было
        $initialRows = $editing
            ? collect($order->items)->map(fn ($item) => [       // ← позиции из JSON
                'product_id' => $item['product_id'] ?? '',
                'size_id'    => $item['size_id'] ?? '',
                'quantity'   => $item['quantity'] ?? 1,
            ])->all()
            : [['product_id' => '', 'size_id' => '', 'quantity' => 1]]; // ← одна пустая строка
    }

    $initialRows = array_values($initialRows);                  // ← делаем индексы 0,1,2...

    if (empty($initialRows)) {
        $initialRows = [['product_id' => '', 'size_id' => '', 'quantity' => 1]]; // ← форма не пустая
    }

    $nextIndex = 0;
    foreach (array_keys($initialRows) as $key) {
        if (is_numeric($key)) {
            $nextIndex = max($nextIndex, ((int) $key) + 1);     // ← следующий свободный индекс
        }
    }

    $sizeMap = $sizes->keyBy('id');                             // ← id размера → модель Size

    $productJson = $products->map(function ($product) use ($sizeMap) {
        return [
            'id'    => $product->id,
            'name'  => $product->name,
            'price' => (float) $product->price,                 // ← число, а не строка
            'sizes' => collect($product->stock ?? [])           // ← остатки из JSON-поля
                ->map(function ($quantity, $sizeId) use ($sizeMap) {
                    $size = $sizeMap->get((int) $sizeId);

                    return [
                        'id'       => (int) $sizeId,
                        'label'    => $size?->label ?? (string) $sizeId,
                        'quantity' => (int) $quantity,          // ← остаток
                    ];
                })
                ->sortBy(fn ($size) => (float) $size['label']) // ← размеры по возрастанию
                ->values()
                ->all(),
        ];
    })->values()->all();
@endphp
```

Разбор:

1. `$editing` — форма редактирует или создаёт.
2. `$formAction` — куда отправлять.
3. `old('items')` — если сервер вернул ошибку, строки не теряются.
4. `$initialRows` — текущие позиции или одна пустая строка.
5. `$nextIndex` — индекс для новой строки, чтобы имена полей не пересекались.
6. `$productJson` — данные для JavaScript: товары, цены, размеры, остатки.

### 6.2. Начало формы

```blade
<form action="{{ $formAction }}" method="POST" id="order-form">
    @csrf                                                       {{-- ← защита формы --}}
    @if($editing)
        @method('PUT')                                          {{-- ← HTML не умеет PUT, подменяем --}}
    @endif
```

### 6.3. Поля заказа

```blade
<input id="customer_name" type="text" name="customer_name"
       value="{{ old('customer_name', $editing ? $order->customer_name : '') }}" required>
       {{-- ← сначала old(), потом данные заказа, потом пусто --}}

<input id="order_date" type="date" name="order_date"
       value="{{ old('order_date', $editing ? $order->order_date->format('Y-m-d') : now()->toDateString()) }}" required>
       {{-- ← формат Y-m-d обязателен для input type="date" --}}

<select id="status" name="status" required>
    @foreach(\App\Models\Order::STATUSES as $value => $label)
        <option value="{{ $value }}" @selected(old('status', $editing ? $order->status : 'new') === $value)>
            {{ $label }}                                        {{-- ← русская подпись статуса --}}
        </option>
    @endforeach
</select>
```

Приоритет значений: `old()` → данные заказа → значение по умолчанию.

### 6.4. Строки таблицы

```blade
@foreach($initialRows as $index => $row)
    <tr class="item-row">
        <td>
            <select name="items[{{ $index }}][product_id]" class="product-select"
                    data-selected="{{ $row['product_id'] ?? '' }}" required></select>
            {{-- ← пустой select: варианты добавит JavaScript --}}
        </td>
        <td>
            <select name="items[{{ $index }}][size_id]" class="size-select"
                    data-selected="{{ $row['size_id'] ?? '' }}" required></select>
            {{-- ← размеры зависят от выбранного товара --}}
        </td>
        <td>
            <input type="number" name="items[{{ $index }}][quantity]" class="qty-input"
                   value="{{ $row['quantity'] ?? 1 }}" min="1" max="999" required>
        </td>
        <td class="price-cell">—</td>                           {{-- ← цену подставит JavaScript --}}
        <td class="line-total">—</td>                           {{-- ← сумму подставит JavaScript --}}
        <td>
            <button type="button" class="btn btn-danger btn-small remove-row" title="Удалить позицию">×</button>
            {{-- ← type="button" обязателен, иначе кнопка отправит форму --}}
        </td>
    </tr>
@endforeach
```

Имена `items[0][product_id]`, `items[0][size_id]`, `items[0][quantity]` Laravel превращает в массив `items`.

### 6.5. Шаблон новой строки

```blade
<template id="item-row-template">                               {{-- ← HTML-шаблон, браузер его не показывает --}}
    <tr class="item-row">
        <td><select name="items[__INDEX__][product_id]" class="product-select" required></select></td>
        <td><select name="items[__INDEX__][size_id]" class="size-select" required></select></td>
        <td><input type="number" name="items[__INDEX__][quantity]" class="qty-input" value="1" min="1" max="999" required></td>
        <td class="price-cell">—</td>
        <td class="line-total">—</td>
        <td><button type="button" class="btn btn-danger btn-small remove-row" title="Удалить позицию">×</button></td>
    </tr>
</template>
```

`__INDEX__` — плейсхолдер. JavaScript заменит его на реальный номер строки.

### 6.6. Итог и кнопки

```blade
<div class="order-total">
    <span>Итого по заказу:</span>
    <strong id="order-total">0 ₽</strong>                       {{-- ← сюда JavaScript пишет сумму --}}
</div>

<div class="form-actions">
    <button type="submit" class="btn">
        {{ $editing ? 'Сохранить изменения' : 'Создать заказ' }} {{-- ← текст зависит от режима --}}
    </button>
    <a href="{{ $editing ? route('admin.orders.show', $order) : route('admin.orders.index') }}" class="btn btn-light">Отмена</a>
</div>
```

### 6.7. JavaScript: инициализация

```js
document.addEventListener('DOMContentLoaded', function () {     // ← ждём загрузку HTML
    const products = @json($productJson);                        // ← PHP-массив превращается в JS-объект
    const body = document.getElementById('items-body');          // ← tbody таблицы
    const template = document.getElementById('item-row-template'); // ← шаблон строки
    let rowIndex = {{ $nextIndex }};                             // ← следующий индекс из PHP
```

### 6.8. Форматирование денег

```js
function formatMoney(value) {
    return new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(value) + ' ₽';
    // ← 12345 превращается в «12 345 ₽»
}
```

### 6.9. Поиск товара

```js
function findProduct(id) {
    return products.find(function (product) {
        return String(product.id) === String(id);               // ← сравниваем как строки
    });
}
```

Значение `<select>` всегда строка, а `id` в JSON — число. Поэтому оба приводятся к строке.

### 6.10. Заполнение списка товаров

```js
function fillProductSelect(select, selectedId) {
    select.innerHTML = '';                                      // ← очищаем старый список
    select.add(new Option('— выберите товар —', ''));           // ← пустой пункт

    products.forEach(function (product) {
        const option = new Option(
            product.name + ' — ' + formatMoney(product.price),  // ← «Кроссовки — 4 990 ₽»
            product.id
        );

        if (String(product.id) === String(selectedId)) {
            option.selected = true;                             // ← восстановить выбор
        }

        select.add(option);
    });
}
```

### 6.11. Заполнение размеров

```js
function fillSizeSelect(row, selectedId) {
    const product = findProduct(row.querySelector('.product-select').value); // ← выбранный товар
    const sizeSelect = row.querySelector('.size-select');

    sizeSelect.innerHTML = '';                                  // ← очищаем размеры

    if (!product) {
        sizeSelect.add(new Option('— сначала товар —', ''));    // ← товар не выбран
        return;
    }

    if (product.sizes.length === 0) {
        sizeSelect.add(new Option('— нет размеров —', ''));     // ← у товара нет размеров
        return;
    }

    product.sizes.forEach(function (size) {
        const suffix = Number(size.quantity) > 0
            ? ' (остаток ' + size.quantity + ')'                // ← есть на складе
            : ' (нет в наличии)';                               // ← нет на складе

        const option = new Option(size.label + suffix, size.id);

        if (String(size.id) === String(selectedId)) {
            option.selected = true;                             // ← восстановить размер
        }

        sizeSelect.add(option);
    });

    if (!selectedId) {                                          // ← размер не был выбран
        const available = product.sizes.find(function (size) {
            return Number(size.quantity) > 0;                   // ← первый доступный
        });

        if (available) {
            sizeSelect.value = available.id;                    // ← выбираем автоматически
        }
    }
}
```

### 6.12. Пересчёт строки и итога

```js
function updateTotal() {
    let total = 0;

    body.querySelectorAll('.item-row').forEach(function (row) {
        const product = findProduct(row.querySelector('.product-select').value);
        const quantity = Math.max(0, Number(row.querySelector('.qty-input').value) || 0);
        // ← пустое поле = 0, отрицательное = 0

        if (product) {
            total += product.price * quantity;                  // ← цена × количество
        }
    });

    document.getElementById('order-total').textContent = formatMoney(total); // ← выводим итог
}

function updateRow(row) {
    const product = findProduct(row.querySelector('.product-select').value);
    const quantity = Math.max(1, Number(row.querySelector('.qty-input').value) || 1);
    const priceCell = row.querySelector('.price-cell');
    const totalCell = row.querySelector('.line-total');

    if (!product) {
        priceCell.textContent = '—';                            // ← товар не выбран
        totalCell.textContent = '—';
    } else {
        priceCell.textContent = formatMoney(product.price);     // ← цена за штуку
        totalCell.textContent = formatMoney(product.price * quantity); // ← сумма строки
    }

    updateTotal();                                              // ← пересчитываем общий итог
}
```

`Number(...) || 0` защищает от пустой строки и `NaN`. `Math.max` не даёт уйти в минус.

### 6.13. Инициализация существующих строк

```js
function initializeRow(row) {
    const productSelect = row.querySelector('.product-select');
    const sizeSelect = row.querySelector('.size-select');

    fillProductSelect(productSelect, productSelect.dataset.selected || ''); // ← товары
    fillSizeSelect(row, sizeSelect.dataset.selected || '');                 // ← размеры
    updateRow(row);                                                         // ← цена и сумма
}

body.querySelectorAll('.item-row').forEach(initializeRow);      // ← каждую строку из PHP
```

### 6.14. Делегирование событий

```js
body.addEventListener('change', function (event) {
    const row = event.target.closest('.item-row');              // ← находим строку события

    if (!row) {
        return;
    }

    if (event.target.classList.contains('product-select')) {
        fillSizeSelect(row, '');                               // ← сменили товар: пересобрать размеры
        updateRow(row);
    } else if (event.target.classList.contains('size-select')
        || event.target.classList.contains('qty-input')) {
        updateRow(row);                                         // ← сменили размер/количество
    }
});

body.addEventListener('input', function (event) {
    if (event.target.classList.contains('qty-input')) {
        updateRow(event.target.closest('.item-row'));           // ← ввод количества
    }
});
```

События висят на `<tbody>`, а не на каждой строке. Поэтому новые строки работают сразу, без повторной привязки.

### 6.15. Удаление строки

```js
body.addEventListener('click', function (event) {
    if (!event.target.classList.contains('remove-row')) {
        return;                                                 // ← клик не по кнопке удаления
    }

    if (body.querySelectorAll('.item-row').length <= 1) {
        alert('В заказе должна быть хотя бы одна позиция.');    // ← последнюю строку нельзя удалить
        return;
    }

    event.target.closest('.item-row').remove();                 // ← удаляем строку
    updateTotal();                                              // ← пересчитываем итог
});
```

### 6.16. Добавление строки

```js
document.getElementById('add-row').addEventListener('click', function () {
    const html = template.innerHTML.replaceAll('__INDEX__', String(rowIndex)); // ← подставляем индекс
    rowIndex++;                                                 // ← следующий будет другим

    body.insertAdjacentHTML('beforeend', html);                 // ← вставляем в конец таблицы
    initializeRow(body.lastElementChild);                       // ← заполняем селекты
});
```

### 6.17. Почему форма сделана именно так

| Решение | Зачем |
|---|---|
| `old('items')` | не терять строки после ошибки валидации |
| `data-selected` | хранить выбор до заполнения динамического списка |
| `<template>` | не дублировать HTML строки в JavaScript |
| делегирование событий | новые строки работают без повторной привязки |
| `type="button"` у удаления | кнопка не отправляет форму |
| серверная проверка остатков | JavaScript можно обойти, сервер — нет |

---

## 7. Формы авторизации и профиля

### 7.1. Методы PUT

```blade
<form action="{{ route('profile.update') }}" method="POST">     {{-- ← браузер отправит POST --}}
    @csrf
    @method('PUT')                                              {{-- ← Laravel увидит PUT --}}
    ...
</form>
```

HTML-формы умеют только GET и POST. `@method('PUT')` добавляет скрытое поле `_method`, по которому Laravel понимает настоящий метод.

### 7.2. Пароли

```blade
<input id="password" type="password" name="password" minlength="6" required>
<input id="password_confirmation" type="password" name="password_confirmation" minlength="6" required>
{{-- ← имя второго поля обязано быть password_confirmation для правила confirmed --}}
```

### 7.3. Ошибки у полей

Сейчас ошибки выводятся общим блоком в layout. Если нужна ошибка рядом с конкретным полем:

```blade
@error('password')                                              {{-- ← есть ошибка у поля password --}}
    <div class="field-error">{{ $message }}</div>               {{-- ← текст ошибки --}}
@enderror
```

---

## 8. CSS: переменные, цвета и адаптивность

### 8.1. Палитра

**Простыми словами:** все основные цвета вынесены в переменные. Чтобы поменять оформление, достаточно изменить значения в одном месте.

```css
:root {
    --white: #ffffff;                                           /* ← основной фон */
    --secondary: #d2f6e7;                                       /* ← светло-мятный акцент */
    --accent: #70b2af;                                          /* ← основной цвет кнопок */
    --accent-dark: #579593;                                     /* ← цвет при наведении */
    --low-stock: #ff8080;                                       /* ← подсветка остатка ≤ 3 */
    --text: #23302e;                                            /* ← основной текст */
    --muted: #64736f;                                           /* ← второстепенный текст */
    --border: #d9e5e1;                                          /* ← рамки */
    --shadow: 0 10px 30px rgba(35, 48, 46, 0.08);              /* ← тень карточек */
}
```

Соответствие требованиям:

| Требование | Переменная |
|---|---|
| `#FFFFFF` | `--white` |
| `#D2F6E7` | `--secondary` |
| `#70B2AF` | `--accent` |
| `#FF8080` | `--low-stock` |
| Calibri | `font-family` у `body` |

Шрифт:

```css
body {
    font-family: Calibri, "Segoe UI", Arial, sans-serif;         /* ← Calibri, если нет — запасные */
}
```

### 8.2. Кнопки

```css
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;                                           /* ← удобно нажимать пальцем */
    padding: 10px 20px;
    border: 1px solid var(--accent);
    border-radius: 10px;
    background: var(--accent);
    color: var(--white);
    font: inherit;                                              /* ← наследуем Calibri */
    font-weight: 700;
    cursor: pointer;
}
```

Модификаторы:

| Класс | Вид |
|---|---|
| `.btn-light` | мятный фон |
| `.btn-outline` | прозрачный фон с рамкой |
| `.btn-danger` | красный, для удаления |
| `.btn-small` | компактный |

### 8.3. Таблицы

```css
.table-wrap {
    overflow-x: auto;                                           /* ← прокрутка на узком экране */
    border: 1px solid var(--border);
    border-radius: 14px;
    background: var(--white);
}

th {
    background: #f4fbf8;                                        /* ← светлая шапка таблицы */
    font-size: 14px;
    white-space: nowrap;                                        /* ← заголовки не переносятся */
}
```

### 8.4. Адаптивные точки

| Ширина | Что меняется |
|---|---|
| `max-width: 1000px` | фильтры в 3 колонки, карточка товара в одну колонку, профиль в одну колонку, сводка заказа в 2 колонки |
| `max-width: 720px` | шапка в колонку, фильтры в 2 колонки, формы в одну колонку, логотип в hero скрывается, корзина в колонку |
| `max-width: 480px` | фильтры в одну колонку, сводка заказа в одну колонку, меньше текст бренда |

### 8.5. Печать

Отдельных стилей для печати нет. Если понадобится:

```css
@media print {
    .site-header,                                               /* ← шапку не печатаем */
    .site-footer,                                               /* ← подвал не печатаем */
    .filters,                                                   /* ← фильтры не печатаем */
    .btn {                                                      /* ← кнопки не печатаем */
        display: none;
    }
}
```

---

## 9. Что проверить при изменении вёрстки

**Простыми словами:** вот короткий чек-лист, чтобы не сломать важные места.

1. Каталог на ширине 1440, 1024, 768 и 375 px.
2. Карточку с остатком 0, 1, 3 и 4 — подсветка только при ≤ 3.
3. Форму фильтров: сброс и пагинация сохраняют параметры.
4. Карточку товара: размер без остатка нельзя выбрать, `max` количества меняется.
5. Корзину: обновление количеств и удаление отдельной строки.
6. Админскую форму: добавление, удаление, смену товара, пересчёт итога, отправку с ошибкой и сохранение введённых строк.
7. Мобильную шапку: пункты меню не вылезают за экран.
8. Контраст текста на красной карточке `#ff8080`.

```text
Проверка → Каталог → Карточка → Корзина → Админская форма → Мобильный вид
```
