<?php

namespace Database\Factories\Frontend\Products;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Frontend\Products\ProductDetail;
use App\Models\User;

class ProductCommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_detail_id' => ProductDetail::inRandomOrder()->first()?->id,
            'user_id' => User::inRandomOrder()->first()?->id ?? null,
            'rating' => rand(3, 5),
            'comment' => $this->faker->sentence(),
            'approved' => true,
        ];
    }
}
