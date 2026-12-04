<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\Size;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'number' => 1,
                'date' => '2026-04-02',
                'customer' => 'Сидорова Анна Дмитриевна',
                'items' => [
                ['product' => 'Кроссовки детские «Звёздочка» экокожа', 'manufacturer' => 'Малыш-Спорт', 'size' => 20, 'quantity' => 1, 'price' => 2190],
                ['product' => 'Сандалии детские «Пчёлка» ортопедические летние', 'manufacturer' => 'Здоровый шаг', 'size' => 22, 'quantity' => 1, 'price' => 2790],
                ],
            ],
            [
                'number' => 2,
                'date' => '2026-04-05',
                'customer' => 'Павлова Елена Петровна',
                'items' => [
                ['product' => 'Сапоги зимние натуральная кожа', 'manufacturer' => 'Барбари', 'size' => 36, 'quantity' => 1, 'price' => 25000],
                ['product' => 'Босоножки «Песчаный берег» коричневые', 'manufacturer' => 'Стиль и комфорт', 'size' => 38, 'quantity' => 1, 'price' => 7500],
                ],
            ],
            [
                'number' => 3,
                'date' => '2026-04-08',
                'customer' => 'Васильева Ольга Игоревна',
                'items' => [
                ['product' => 'Сапоги трубы демисезонные замшевые', 'manufacturer' => 'Твой комфорт', 'size' => 37, 'quantity' => 1, 'price' => 17000],
                ['product' => 'Кроссовки летние кожаные', 'manufacturer' => 'Топ-Топ', 'size' => 37, 'quantity' => 1, 'price' => 8565],
                ['product' => 'Кроссовки «Стиль и комфорт»', 'manufacturer' => 'Стиль и комфорт', 'size' => 35, 'quantity' => 1, 'price' => 7795],
                ],
            ],
            [
                'number' => 4,
                'date' => '2026-04-12',
                'customer' => 'Лебедева Ирина Владимировна',
                'items' => [
                ['product' => 'Туфли женские натуральная кожа с металлическими вставками', 'manufacturer' => 'Кожевенные традиции', 'size' => 38, 'quantity' => 1, 'price' => 7757],
                ['product' => 'Демисезонные туфли натуральная кожа', 'manufacturer' => 'Модный силуэт', 'size' => 38, 'quantity' => 1, 'price' => 12340],
                ['product' => 'Босоножки женские «Летний бриз»', 'manufacturer' => 'Модный силуэт', 'size' => 39, 'quantity' => 1, 'price' => 7130],
                ['product' => 'Кроссовки кожаные', 'manufacturer' => 'Стиль и комфорт', 'size' => 36, 'quantity' => 1, 'price' => 8765],
                ['product' => 'Сапоги осенние натуральная кожа', 'manufacturer' => 'Барбари', 'size' => 39, 'quantity' => 1, 'price' => 15000],
                ],
            ],
            [
                'number' => 5,
                'date' => '2026-04-18',
                'customer' => 'Морозов Сергей Павлович',
                'items' => [
                ['product' => 'Кроссовки', 'manufacturer' => 'Топ-Топ', 'size' => 41, 'quantity' => 1, 'price' => 9567],
                ['product' => 'Ботинки мужские демисезонные', 'manufacturer' => 'Барбари', 'size' => 41, 'quantity' => 1, 'price' => 21500],
                ['product' => 'Кроссовки «Азимут Бег»', 'manufacturer' => 'Азимут', 'size' => 39, 'quantity' => 1, 'price' => 7890],
                ],
            ],
            [
                'number' => 6,
                'date' => '2026-04-22',
                'customer' => 'Михайлова Татьяна Юрьевна',
                'items' => [
                ['product' => 'Черные туфли в классическом стиле', 'manufacturer' => 'Барбари', 'size' => 40, 'quantity' => 1, 'price' => 24569],
                ['product' => 'Ботинки черные из натуральной кожи', 'manufacturer' => 'Кожевенные традиции', 'size' => 42, 'quantity' => 1, 'price' => 14567],
                ['product' => 'Ботинки зимние классические', 'manufacturer' => 'Барбари', 'size' => 41, 'quantity' => 1, 'price' => 15670],
                ],
            ],
            [
                'number' => 7,
                'date' => '2026-04-25',
                'customer' => 'Алексеев Артём Евгеньевич',
                'items' => [
                ['product' => 'Сапожки детские «Принцесса» кожаные', 'manufacturer' => 'Весна', 'size' => 18, 'quantity' => 1, 'price' => 4290],
                ['product' => 'Кроссовки детские «Звёздочка» экокожа', 'manufacturer' => 'Малыш-Спорт', 'size' => 21, 'quantity' => 2, 'price' => 2190],
                ['product' => 'Сандалии детские «Морячок» текстильные с фиксатором', 'manufacturer' => 'Карапуз', 'size' => 28, 'quantity' => 1, 'price' => 1690],
                ],
            ],
            [
                'number' => 8,
                'date' => '2026-04-28',
                'customer' => 'Николаев Владимир Иванович',
                'items' => [
                ['product' => 'Туфли из натуральной кожи', 'manufacturer' => 'Берестов', 'size' => 44, 'quantity' => 1, 'price' => 25625],
                ['product' => 'Кроссовки «Азимут Бег»', 'manufacturer' => 'Азимут', 'size' => 40, 'quantity' => 3, 'price' => 7890],
                ['product' => 'Кроссовки для бега «Драйв»', 'manufacturer' => 'Азимут', 'size' => 43, 'quantity' => 2, 'price' => 6550],
                ],
            ],
            [
                'number' => 9,
                'date' => '2026-05-05',
                'customer' => 'Смирнов Дмитрий Владимирович',
                'items' => [
                ['product' => 'Кроссовки детские «Гонщик» экокожа', 'manufacturer' => 'Топ-Топ', 'size' => 33, 'quantity' => 1, 'price' => 2490],
                ['product' => 'Сапожки детские «Медвежонок» демисезонные непромокаемые', 'manufacturer' => 'Северята', 'size' => 22, 'quantity' => 2, 'price' => 3190],
                ],
            ],
            [
                'number' => 10,
                'date' => '2026-05-08',
                'customer' => 'Павлова Елена Петровна',
                'items' => [
                ['product' => 'Туфли классические лодочки натуральная кожа', 'manufacturer' => 'Стиль и комфорт', 'size' => 35, 'quantity' => 1, 'price' => 7550],
                ['product' => 'Босоножки женские «Летний бриз»', 'manufacturer' => 'Модный силуэт', 'size' => 37, 'quantity' => 1, 'price' => 7130],
                ['product' => 'Демисезонные туфли натуральная кожа', 'manufacturer' => 'Модный силуэт', 'size' => 36, 'quantity' => 1, 'price' => 12340],
                ['product' => 'Кроссовки кожаные', 'manufacturer' => 'Стиль и комфорт', 'size' => 35, 'quantity' => 2, 'price' => 8765],
                ],
            ],
        ];

        $users = User::all();

        foreach ($orders as $row) {
            $customer = $users->first(fn (User $user) => $user->full_name === $row['customer']);

            $order = Order::updateOrCreate(
                ['id' => $row['number']],
                [
                    'user_id' => $customer?->id,
                    'customer_name' => $row['customer'],
                    'order_date' => $row['date'],
                    'status' => 'completed',
                    'total' => 0,
                ]
            );

            $items = [];
            $total = 0;

            foreach ($row['items'] as $item) {
                $product = Product::where('name', $item['product'])
                    ->where('manufacturer', $item['manufacturer'])
                    ->first();

                if (! $product) {
                    $product = Product::where('name', 'like', $item['product'].'%')
                        ->where('manufacturer', $item['manufacturer'])
                        ->first();
                }

                if (! $product) {
                    continue;
                }

                $size = Size::where('value', $item['size'])->firstOrFail();
                $lineTotal = $item['quantity'] * $item['price'];

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'manufacturer' => $product->manufacturer,
                    'size_id' => $size->id,
                    'size_label' => $size->label,
                    'quantity' => (int) $item['quantity'],
                    'unit_price' => (float) $item['price'],
                    'total' => (float) $lineTotal,
                    'stock_deducted' => false,
                ];

                $total += $lineTotal;
            }

            $order->update(['total' => $total, 'items' => $items]);
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("SELECT setval(pg_get_serial_sequence('orders', 'id'), (SELECT MAX(id) FROM orders))");
        }
    }
}
