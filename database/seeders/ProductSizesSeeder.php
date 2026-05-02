<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSizesSeeder extends Seeder
{
    public function run()
    {
        // Örnek ürün ID'leri (gerçek veritabanındaki product.id değerleri olmalı)
        // Bunları istersen otomatik çekebilirim ama şimdilik örnek 1 ürün üzerinden gidiyoruz.
        $productId = 1; // örnek ürün

        $sizes = [
            [
                'product_id'      => $productId,
                'label'           => '80 x Rulo',
                'width_cm'        => 80,
                'min_length'      => 1.00,
                'max_length'      => 30.00,
                'step_length'     => 0.10,
                'price_per_meter' => 250.00,
                'type'            => 'rulo',
                'is_active'       => true,
            ],
            [
                'product_id'      => $productId,
                'label'           => '100 x Rulo',
                'width_cm'        => 100,
                'min_length'      => 1.00,
                'max_length'      => 25.00,
                'step_length'     => 0.10,
                'price_per_meter' => 300.00,
                'type'            => 'rulo',
                'is_active'       => true,
            ],
            [
                'product_id'      => $productId,
                'label'           => '120 x Rulo',
                'width_cm'        => 120,
                'min_length'      => 1.00,
                'max_length'      => 20.00,
                'step_length'     => 0.10,
                'price_per_meter' => 350.00,
                'type'            => 'rulo',
                'is_active'       => true,
            ],
        ];

        DB::table('product_sizes')->insert($sizes);
    }
}
