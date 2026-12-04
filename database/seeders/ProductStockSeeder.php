<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Size;
use Illuminate\Database\Seeder;

class ProductStockSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['product' => 'Кроссовки детские «Звёздочка» экокожа', 'manufacturer' => 'Малыш-Спорт', 'size' => 20, 'quantity' => 20],
            ['product' => 'Кроссовки детские «Звёздочка» экокожа', 'manufacturer' => 'Малыш-Спорт', 'size' => 21, 'quantity' => 20],
            ['product' => 'Кроссовки детские «Звёздочка» экокожа', 'manufacturer' => 'Малыш-Спорт', 'size' => 22, 'quantity' => 20],
            ['product' => 'Кроссовки детские «Звёздочка» экокожа', 'manufacturer' => 'Малыш-Спорт', 'size' => 23, 'quantity' => 20],
            ['product' => 'Кроссовки детские «Звёздочка» экокожа', 'manufacturer' => 'Малыш-Спорт', 'size' => 24, 'quantity' => 20],
            ['product' => 'Кроссовки детские «Звёздочка» экокожа', 'manufacturer' => 'Малыш-Спорт', 'size' => 25, 'quantity' => 20],
            ['product' => 'Кроссовки детские «Гонщик» экокожа', 'manufacturer' => 'Топ-Топ', 'size' => 33, 'quantity' => 2],
            ['product' => 'Кроссовки детские «Гонщик» экокожа', 'manufacturer' => 'Топ-Топ', 'size' => 34, 'quantity' => 2],
            ['product' => 'Кроссовки детские «Радуга» экокожа перфорированная', 'manufacturer' => 'Лапушка', 'size' => 19, 'quantity' => 30],
            ['product' => 'Кроссовки детские «Радуга» экокожа перфорированная', 'manufacturer' => 'Лапушка', 'size' => 20, 'quantity' => 30],
            ['product' => 'Сапожки детские «Снежинка» зимние на меху', 'manufacturer' => 'Тёплые ножки', 'size' => 19, 'quantity' => 15],
            ['product' => 'Сапожки детские «Снежинка» зимние на меху', 'manufacturer' => 'Тёплые ножки', 'size' => 20, 'quantity' => 15],
            ['product' => 'Сапожки детские «Медвежонок» демисезонные непромокаемые', 'manufacturer' => 'Северята', 'size' => 21, 'quantity' => 5],
            ['product' => 'Сапожки детские «Медвежонок» демисезонные непромокаемые', 'manufacturer' => 'Северята', 'size' => 22, 'quantity' => 5],
            ['product' => 'Сапожки детские «Медвежонок» демисезонные непромокаемые', 'manufacturer' => 'Северята', 'size' => 23, 'quantity' => 5],
            ['product' => 'Сапожки детские «Принцесса» кожаные', 'manufacturer' => 'Весна', 'size' => 18, 'quantity' => 4],
            ['product' => 'Сапожки детские «Принцесса» кожаные', 'manufacturer' => 'Весна', 'size' => 19, 'quantity' => 4],
            ['product' => 'Сапожки детские «Принцесса» кожаные', 'manufacturer' => 'Весна', 'size' => 20, 'quantity' => 4],
            ['product' => 'Сандалии детские «Пчёлка» ортопедические летние', 'manufacturer' => 'Здоровый шаг', 'size' => 21, 'quantity' => 4],
            ['product' => 'Сандалии детские «Пчёлка» ортопедические летние', 'manufacturer' => 'Здоровый шаг', 'size' => 22, 'quantity' => 4],
            ['product' => 'Сандалии детские «Пчёлка» ортопедические летние', 'manufacturer' => 'Здоровый шаг', 'size' => 23, 'quantity' => 4],
            ['product' => 'Сандалии детские «Пчёлка» ортопедические летние', 'manufacturer' => 'Здоровый шаг', 'size' => 24, 'quantity' => 4],
            ['product' => 'Сандалии детские «Морячок» текстильные с фиксатором', 'manufacturer' => 'Карапуз', 'size' => 27, 'quantity' => 7],
            ['product' => 'Сандалии детские «Морячок» текстильные с фиксатором', 'manufacturer' => 'Карапуз', 'size' => 28, 'quantity' => 7],
            ['product' => 'Сандалии детские «Морячок» текстильные с фиксатором', 'manufacturer' => 'Карапуз', 'size' => 29, 'quantity' => 7],
            ['product' => 'Сандалии детские «Морячок» текстильные с фиксатором', 'manufacturer' => 'Карапуз', 'size' => 30, 'quantity' => 7],
            ['product' => 'Туфли детские «Бантик» лаковые праздничные', 'manufacturer' => 'Маленький франт', 'size' => 18, 'quantity' => 7],
            ['product' => 'Туфли детские «Бантик» лаковые праздничные', 'manufacturer' => 'Маленький франт', 'size' => 19, 'quantity' => 7],
            ['product' => 'Туфли детские «Бантик» лаковые праздничные', 'manufacturer' => 'Маленький франт', 'size' => 20, 'quantity' => 7],
            ['product' => 'Сапоги зимние натуральная кожа', 'manufacturer' => 'Барбари', 'size' => 36, 'quantity' => 12],
            ['product' => 'Сапоги зимние натуральная кожа', 'manufacturer' => 'Барбари', 'size' => 37, 'quantity' => 12],
            ['product' => 'Сапоги осенние натуральная кожа', 'manufacturer' => 'Барбари', 'size' => 39, 'quantity' => 2],
            ['product' => 'Сапоги осенние натуральная кожа', 'manufacturer' => 'Барбари', 'size' => 40, 'quantity' => 2],
            ['product' => 'Сапоги трубы демисезонные замшевые', 'manufacturer' => 'Твой комфорт', 'size' => 37, 'quantity' => 5],
            ['product' => 'Сапоги трубы демисезонные замшевые', 'manufacturer' => 'Твой комфорт', 'size' => 39, 'quantity' => 5],
            ['product' => 'Сапоги трубы демисезонные замшевые', 'manufacturer' => 'Твой комфорт', 'size' => 40, 'quantity' => 5],
            ['product' => 'Босоножки «Песчаный берег» коричневые', 'manufacturer' => 'Стиль и комфорт', 'size' => 36, 'quantity' => 10],
            ['product' => 'Босоножки «Песчаный берег» коричневые', 'manufacturer' => 'Стиль и комфорт', 'size' => 37, 'quantity' => 10],
            ['product' => 'Босоножки «Песчаный берег» коричневые', 'manufacturer' => 'Стиль и комфорт', 'size' => 38, 'quantity' => 10],
            ['product' => 'Босоножки «Песчаный берег» коричневые', 'manufacturer' => 'Стиль и комфорт', 'size' => 39, 'quantity' => 10],
            ['product' => 'Босоножки «Песчаный берег» коричневые', 'manufacturer' => 'Стиль и комфорт', 'size' => 40, 'quantity' => 10],
            ['product' => 'Женские босоножки «Черный кофе» со скульптурным каблуком', 'manufacturer' => 'Кожевенные традиции', 'size' => 35, 'quantity' => 3],
            ['product' => 'Босоножки женские «Летний бриз»', 'manufacturer' => 'Модный силуэт', 'size' => 37, 'quantity' => 23],
            ['product' => 'Босоножки женские «Летний бриз»', 'manufacturer' => 'Модный силуэт', 'size' => 39, 'quantity' => 23],
            ['product' => 'Босоножки женские «Летний бриз»', 'manufacturer' => 'Модный силуэт', 'size' => 40, 'quantity' => 23],
            ['product' => 'Демисезонные туфли натуральная кожа', 'manufacturer' => 'Модный силуэт', 'size' => 36, 'quantity' => 25],
            ['product' => 'Демисезонные туфли натуральная кожа', 'manufacturer' => 'Модный силуэт', 'size' => 37, 'quantity' => 25],
            ['product' => 'Демисезонные туфли натуральная кожа', 'manufacturer' => 'Модный силуэт', 'size' => 38, 'quantity' => 25],
            ['product' => 'Туфли женские натуральная кожа с металлическими вставками', 'manufacturer' => 'Кожевенные традиции', 'size' => 36, 'quantity' => 4],
            ['product' => 'Туфли женские натуральная кожа с металлическими вставками', 'manufacturer' => 'Кожевенные традиции', 'size' => 38, 'quantity' => 4],
            ['product' => 'Туфли женские натуральная кожа с металлическими вставками', 'manufacturer' => 'Кожевенные традиции', 'size' => 39, 'quantity' => 4],
            ['product' => 'Туфли женские натуральная кожа с металлическими вставками', 'manufacturer' => 'Кожевенные традиции', 'size' => 40, 'quantity' => 4],
            ['product' => 'Туфли классические лодочки натуральная кожа', 'manufacturer' => 'Стиль и комфорт', 'size' => 35, 'quantity' => 9],
            ['product' => 'Туфли классические лодочки натуральная кожа', 'manufacturer' => 'Стиль и комфорт', 'size' => 38, 'quantity' => 9],
            ['product' => 'Кроссовки белые с оранжевым и красным', 'manufacturer' => 'Топ-Топ', 'size' => 35, 'quantity' => 2],
            ['product' => 'Кроссовки белые с оранжевым и красным', 'manufacturer' => 'Топ-Топ', 'size' => 36, 'quantity' => 2],
            ['product' => 'Кроссовки летние кожаные', 'manufacturer' => 'Топ-Топ', 'size' => 37, 'quantity' => 5],
            ['product' => 'Кроссовки летние кожаные', 'manufacturer' => 'Топ-Топ', 'size' => 37.5, 'quantity' => 5],
            ['product' => 'Кроссовки летние кожаные', 'manufacturer' => 'Топ-Топ', 'size' => 38, 'quantity' => 5],
            ['product' => 'Кроссовки летние кожаные', 'manufacturer' => 'Топ-Топ', 'size' => 38.5, 'quantity' => 5],
            ['product' => 'Кроссовки кожаные', 'manufacturer' => 'Стиль и комфорт', 'size' => 35, 'quantity' => 16],
            ['product' => 'Кроссовки кожаные', 'manufacturer' => 'Стиль и комфорт', 'size' => 36, 'quantity' => 16],
            ['product' => 'Кроссовки кожаные', 'manufacturer' => 'Стиль и комфорт', 'size' => 38, 'quantity' => 16],
            ['product' => 'Кроссовки кожаные', 'manufacturer' => 'Стиль и комфорт', 'size' => 39, 'quantity' => 16],
            ['product' => 'Кроссовки «Стиль и комфорт»', 'manufacturer' => 'Стиль и комфорт', 'size' => 35, 'quantity' => 3],
            ['product' => 'Кроссовки «Стиль и комфорт»', 'manufacturer' => 'Стиль и комфорт', 'size' => 38, 'quantity' => 3],
            ['product' => 'Кроссовки для бега «Драйв»', 'manufacturer' => 'Азимут', 'size' => 41.5, 'quantity' => 18],
            ['product' => 'Кроссовки для бега «Драйв»', 'manufacturer' => 'Азимут', 'size' => 42, 'quantity' => 18],
            ['product' => 'Кроссовки для бега «Драйв»', 'manufacturer' => 'Азимут', 'size' => 42.5, 'quantity' => 18],
            ['product' => 'Кроссовки для бега «Драйв»', 'manufacturer' => 'Азимут', 'size' => 43, 'quantity' => 18],
            ['product' => 'Кроссовки «Азимут Бег»', 'manufacturer' => 'Азимут', 'size' => 38, 'quantity' => 50],
            ['product' => 'Кроссовки «Азимут Бег»', 'manufacturer' => 'Азимут', 'size' => 38.5, 'quantity' => 50],
            ['product' => 'Кроссовки «Азимут Бег»', 'manufacturer' => 'Азимут', 'size' => 39, 'quantity' => 50],
            ['product' => 'Кроссовки «Азимут Бег»', 'manufacturer' => 'Азимут', 'size' => 39.5, 'quantity' => 50],
            ['product' => 'Кроссовки «Азимут Бег»', 'manufacturer' => 'Азимут', 'size' => 40, 'quantity' => 50],
            ['product' => 'Кроссовки «Азимут Бег»', 'manufacturer' => 'Азимут', 'size' => 41, 'quantity' => 50],
            ['product' => 'Кроссовки', 'manufacturer' => 'Топ-Топ', 'size' => 41, 'quantity' => 3],
            ['product' => 'Кроссовки', 'manufacturer' => 'Топ-Топ', 'size' => 42, 'quantity' => 3],
            ['product' => 'Кроссовки', 'manufacturer' => 'Топ-Топ', 'size' => 44, 'quantity' => 3],
            ['product' => 'Черные туфли в классическом стиле', 'manufacturer' => 'Барбари', 'size' => 40, 'quantity' => 23],
            ['product' => 'Черные туфли в классическом стиле', 'manufacturer' => 'Барбари', 'size' => 41, 'quantity' => 23],
            ['product' => 'Черные туфли в классическом стиле', 'manufacturer' => 'Барбари', 'size' => 43, 'quantity' => 23],
            ['product' => 'Туфли мужские светлые классика демисезонные', 'manufacturer' => 'Берестов', 'size' => 42, 'quantity' => 15],
            ['product' => 'Туфли мужские светлые классика демисезонные', 'manufacturer' => 'Берестов', 'size' => 43, 'quantity' => 15],
            ['product' => 'Туфли мужские светлые классика демисезонные', 'manufacturer' => 'Берестов', 'size' => 44, 'quantity' => 15],
            ['product' => 'Туфли из натуральной кожи', 'manufacturer' => 'Берестов', 'size' => 44, 'quantity' => 3],
            ['product' => 'Ботинки мужские демисезонные', 'manufacturer' => 'Барбари', 'size' => 41, 'quantity' => 1],
            ['product' => 'Ботинки мужские демисезонные', 'manufacturer' => 'Барбари', 'size' => 42, 'quantity' => 1],
            ['product' => 'Ботинки черные из натуральной кожи', 'manufacturer' => 'Кожевенные традиции', 'size' => 42, 'quantity' => 20],
            ['product' => 'Ботинки черные из натуральной кожи', 'manufacturer' => 'Кожевенные традиции', 'size' => 43, 'quantity' => 20],
            ['product' => 'Ботинки зимние классические', 'manufacturer' => 'Барбари', 'size' => 41, 'quantity' => 30],
            ['product' => 'Ботинки зимние классические', 'manufacturer' => 'Барбари', 'size' => 42, 'quantity' => 30],
        ];

        foreach ($rows as $row) {
            $product = Product::where('name', $row['product'])
                ->where('manufacturer', $row['manufacturer'])
                ->first();

            if (! $product) {
                $product = Product::where('name', 'like', $row['product'].'%')
                    ->where('manufacturer', $row['manufacturer'])
                    ->first();
            }

            if (! $product) {
                continue;
            }

            $size = Size::where('value', $row['size'])->firstOrFail();

            $product->setStockForSize($size->id, (int) $row['quantity']);
            $product->save();
        }
    }
}
