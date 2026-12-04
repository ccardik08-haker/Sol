@php
    $editing = isset($order) && $order;
    $formAction = $editing ? route('admin.orders.update', $order) : route('admin.orders.store');
    $initialRows = old('items');

    if ($initialRows === null) {
        $initialRows = $editing
            ? collect($order->items)->map(fn ($item) => [
                'product_id' => $item['product_id'] ?? '',
                'size_id' => $item['size_id'] ?? '',
                'quantity' => $item['quantity'] ?? 1,
            ])->all()
            : [['product_id' => '', 'size_id' => '', 'quantity' => 1]];
    }

    $initialRows = array_values($initialRows);

    if (empty($initialRows)) {
        $initialRows = [['product_id' => '', 'size_id' => '', 'quantity' => 1]];
    }

    $nextIndex = 0;
    foreach (array_keys($initialRows) as $key) {
        if (is_numeric($key)) {
            $nextIndex = max($nextIndex, ((int) $key) + 1);
        }
    }

    $sizeMap = $sizes->keyBy('id');

    $productJson = $products->map(function ($product) use ($sizeMap) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'sizes' => collect($product->stock ?? [])
                ->map(function ($quantity, $sizeId) use ($sizeMap) {
                    $size = $sizeMap->get((int) $sizeId);

                    return [
                        'id' => (int) $sizeId,
                        'label' => $size?->label ?? (string) $sizeId,
                        'quantity' => (int) $quantity,
                    ];
                })
                ->sortBy(fn ($size) => (float) $size['label'])
                ->values()
                ->all(),
        ];
    })->values()->all();
@endphp

<form action="{{ $formAction }}" method="POST" id="order-form">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div class="form-card">
        <div class="form-grid">
            <div class="field field-full">
                <label for="customer_name">ФИО клиента</label>
                <input id="customer_name" type="text" name="customer_name"
                       value="{{ old('customer_name', $editing ? $order->customer_name : '') }}" required>
            </div>

            <div class="field">
                <label for="order_date">Дата заказа</label>
                <input id="order_date" type="date" name="order_date"
                       value="{{ old('order_date', $editing ? $order->order_date->format('Y-m-d') : now()->toDateString()) }}" required>
            </div>

            <div class="field">
                <label for="status">Статус заказа</label>
                <select id="status" name="status" required>
                    @foreach(\App\Models\Order::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $editing ? $order->status : 'new') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <h2 style="margin-top: 28px;">Состав заказа</h2>

    <div class="table-wrap">
        <table class="items-table">
            <thead>
            <tr>
                <th style="min-width: 300px;">Товар</th>
                <th>Размер</th>
                <th>Количество</th>
                <th>Цена</th>
                <th>Сумма</th>
                <th></th>
            </tr>
            </thead>
            <tbody id="items-body">
            @foreach($initialRows as $index => $row)
                <tr class="item-row">
                    <td>
                        <select name="items[{{ $index }}][product_id]" class="product-select"
                                data-selected="{{ $row['product_id'] ?? '' }}" required></select>
                    </td>
                    <td>
                        <select name="items[{{ $index }}][size_id]" class="size-select"
                                data-selected="{{ $row['size_id'] ?? '' }}" required></select>
                    </td>
                    <td>
                        <input type="number" name="items[{{ $index }}][quantity]" class="qty-input"
                               value="{{ $row['quantity'] ?? 1 }}" min="1" max="999" required>
                    </td>
                    <td class="price-cell">—</td>
                    <td class="line-total">—</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-small remove-row" title="Удалить позицию">×</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <template id="item-row-template">
        <tr class="item-row">
            <td><select name="items[__INDEX__][product_id]" class="product-select" required></select></td>
            <td><select name="items[__INDEX__][size_id]" class="size-select" required></select></td>
            <td><input type="number" name="items[__INDEX__][quantity]" class="qty-input" value="1" min="1" max="999" required></td>
            <td class="price-cell">—</td>
            <td class="line-total">—</td>
            <td><button type="button" class="btn btn-danger btn-small remove-row" title="Удалить позицию">×</button></td>
        </tr>
    </template>

    <div style="margin-top: 14px;">
        <button type="button" id="add-row" class="btn btn-light">+ Добавить позицию</button>
    </div>

    <div class="order-total">
        <span>Итого по заказу:</span>
        <strong id="order-total">0 ₽</strong>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">{{ $editing ? 'Сохранить изменения' : 'Создать заказ' }}</button>
        <a href="{{ $editing ? route('admin.orders.show', $order) : route('admin.orders.index') }}" class="btn btn-light">Отмена</a>
    </div>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const products = @json($productJson);
            const body = document.getElementById('items-body');
            const template = document.getElementById('item-row-template');
            let rowIndex = {{ $nextIndex }};

            function formatMoney(value) {
                return new Intl.NumberFormat('ru-RU', {maximumFractionDigits: 0}).format(value) + ' ₽';
            }

            function findProduct(id) {
                return products.find(function (product) {
                    return String(product.id) === String(id);
                });
            }

            function fillProductSelect(select, selectedId) {
                select.innerHTML = '';
                select.add(new Option('— выберите товар —', ''));

                products.forEach(function (product) {
                    const option = new Option(product.name + ' — ' + formatMoney(product.price), product.id);

                    if (String(product.id) === String(selectedId)) {
                        option.selected = true;
                    }

                    select.add(option);
                });
            }

            function fillSizeSelect(row, selectedId) {
                const product = findProduct(row.querySelector('.product-select').value);
                const sizeSelect = row.querySelector('.size-select');

                sizeSelect.innerHTML = '';

                if (!product) {
                    sizeSelect.add(new Option('— сначала товар —', ''));
                    return;
                }

                if (product.sizes.length === 0) {
                    sizeSelect.add(new Option('— нет размеров —', ''));
                    return;
                }

                product.sizes.forEach(function (size) {
                    const suffix = Number(size.quantity) > 0
                        ? ' (остаток ' + size.quantity + ')'
                        : ' (нет в наличии)';
                    const option = new Option(size.label + suffix, size.id);

                    if (String(size.id) === String(selectedId)) {
                        option.selected = true;
                    }

                    sizeSelect.add(option);
                });

                if (!selectedId) {
                    const available = product.sizes.find(function (size) {
                        return Number(size.quantity) > 0;
                    });

                    if (available) {
                        sizeSelect.value = available.id;
                    }
                }
            }

            function updateTotal() {
                let total = 0;

                body.querySelectorAll('.item-row').forEach(function (row) {
                    const product = findProduct(row.querySelector('.product-select').value);
                    const quantity = Math.max(0, Number(row.querySelector('.qty-input').value) || 0);

                    if (product) {
                        total += product.price * quantity;
                    }
                });

                document.getElementById('order-total').textContent = formatMoney(total);
            }

            function updateRow(row) {
                const product = findProduct(row.querySelector('.product-select').value);
                const quantity = Math.max(1, Number(row.querySelector('.qty-input').value) || 1);
                const priceCell = row.querySelector('.price-cell');
                const totalCell = row.querySelector('.line-total');

                if (!product) {
                    priceCell.textContent = '—';
                    totalCell.textContent = '—';
                } else {
                    priceCell.textContent = formatMoney(product.price);
                    totalCell.textContent = formatMoney(product.price * quantity);
                }

                updateTotal();
            }

            function initializeRow(row) {
                const productSelect = row.querySelector('.product-select');
                const sizeSelect = row.querySelector('.size-select');

                fillProductSelect(productSelect, productSelect.dataset.selected || '');
                fillSizeSelect(row, sizeSelect.dataset.selected || '');
                updateRow(row);
            }

            body.querySelectorAll('.item-row').forEach(initializeRow);

            body.addEventListener('change', function (event) {
                const row = event.target.closest('.item-row');

                if (!row) {
                    return;
                }

                if (event.target.classList.contains('product-select')) {
                    fillSizeSelect(row, '');
                    updateRow(row);
                } else if (event.target.classList.contains('size-select')
                    || event.target.classList.contains('qty-input')) {
                    updateRow(row);
                }
            });

            body.addEventListener('input', function (event) {
                if (event.target.classList.contains('qty-input')) {
                    updateRow(event.target.closest('.item-row'));
                }
            });

            body.addEventListener('click', function (event) {
                if (!event.target.classList.contains('remove-row')) {
                    return;
                }

                if (body.querySelectorAll('.item-row').length <= 1) {
                    alert('В заказе должна быть хотя бы одна позиция.');
                    return;
                }

                event.target.closest('.item-row').remove();
                updateTotal();
            });

            document.getElementById('add-row').addEventListener('click', function () {
                const html = template.innerHTML.replaceAll('__INDEX__', String(rowIndex));
                rowIndex++;

                body.insertAdjacentHTML('beforeend', html);
                initializeRow(body.lastElementChild);
            });
        });
    </script>
@endpush
