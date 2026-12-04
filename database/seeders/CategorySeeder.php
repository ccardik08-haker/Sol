<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Детская обувь', 'Женская обувь', 'Мужская обувь'] as $name) {
            Category::updateOrCreate(['name' => $name]);
        }
    }
}
