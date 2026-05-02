<?php

namespace Database\Factories\Frontend\Products;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Frontend\Products\Product;
use App\Models\Frontend\HaliModelleri\HaliModel;

class ProductDetailFactory extends Factory
{
    public function definition(): array
    {
        $sizes = ['80x150', '160x230', '200x290', '240x340'];
        $priceTry = $this->faker->numberBetween(2000, 8000);

        return [
            'product_id' => Product::inRandomOrder()->first()?->id,
            'category_id' => HaliModel::inRandomOrder()->first()?->id,
            'sku' => strtoupper($this->faker->bothify('SKU###??')),
            'name' => ucfirst($this->faker->words(3, true)),
            'description' => $this->faker->paragraph(),

            // Fiyatlar
            'price_try' => $priceTry,
            'price_usd' => round($priceTry / 30, 2),
            'price_eur' => round($priceTry / 33, 2),

            // İndirimli fiyatlar
            'discount_price_try' => $priceTry * 0.9,
            'discount_price_usd' => round(($priceTry / 30) * 0.9, 2),
            'discount_price_eur' => round(($priceTry / 33) * 0.9, 2),
            'discount_expires_at' => now()->addDays(rand(5, 30)),

            'images' => [
                '/uploads/products/sample1.webp',
                '/uploads/products/sample2.webp'
            ],
            'tags' => ['modern', 'dokuma'],

            'size' => $this->faker->randomElement($sizes),
            'stock' => rand(5, 200),
            'rating_avg' => rand(3, 5),
            'rating_count' => rand(0, 50),
        ];
    }
}
