<?php

namespace Database\Factories\Frontend\Products;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Frontend\HaliModelleri\HaliModel;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->words(2, true);

        return [
            'category_id' => HaliModel::inRandomOrder()->first()?->id,
            'name' => ucfirst($name),
            'slug' => Str::slug($name . '-' . rand(100, 999)),
            'description' => $this->faker->paragraph(),
            'is_active' => true,
        ];
    }
}
