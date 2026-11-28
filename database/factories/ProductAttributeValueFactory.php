<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\CategoryAttribute;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductAttributeValueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'category_attribute_id' => CategoryAttribute::factory(),
            'value_text' => fake()->word(),
            'value_number' => null,
            'value_boolean' => null,
            'value_json' => null,
        ];
    }
}
