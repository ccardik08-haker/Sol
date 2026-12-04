<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            SubcategorySeeder::class,
            SizeSeeder::class,
            UserSeeder::class,
            ProductSeeder::class,
            ProductStockSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
