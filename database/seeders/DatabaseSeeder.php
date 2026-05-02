<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        //User::factory()->create([
        //    'name' => 'Test User',
        //    'email' => 'test@example.com',
        // ]);

        //$this->call([
         //   CategoriesSeeder::class,

        //]);

        // Mevcut kategorileri kullanıyoruz, yeniden seed etmiyoruz.

        $this->call([
        CategorySeeder::class,
        ]);

        // Ürünler
        \App\Models\Frontend\Products\Product::factory(10)->create();

        // Varyantlar
        \App\Models\Frontend\Products\ProductDetail::factory(30)->create();

        // Yorumlar
        \App\Models\Frontend\Products\ProductComment::factory(100)->create();

        $this->call([BlogSeeder::class,
            ProductSizesSeeder::class,
        ]);
    }
}
