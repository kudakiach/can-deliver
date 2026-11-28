<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'image_path' => 'products/' . fake()->uuid() . '.jpg',
            'disk' => 'public',
            'alt_text' => fake()->sentence(5),
            'is_primary' => false,
            'sort_order' => fake()->numberBetween(1, 10),
            'size_bytes' => fake()->numberBetween(50000, 2000000),
            'mime_type' => 'image/jpeg',
        ];
    }
}
