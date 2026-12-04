<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;

class SubcategorySeeder extends Seeder
{
    public function run(): void
    {
        $subcategories = [
            'Детская обувь' => ['Кроссовки', 'Сапоги', 'Босоножки', 'Туфли'],
            'Женская обувь' => ['Сапоги', 'Босоножки', 'Туфли', 'Кроссовки'],
            'Мужская обувь' => ['Кроссовки', 'Туфли', 'Ботинки'],
        ];

        foreach ($subcategories as $categoryName => $names) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            foreach ($names as $name) {
                Subcategory::updateOrCreate([
                    'category_id' => $category->id,
                    'name' => $name,
                ]);
            }
        }
    }
}
