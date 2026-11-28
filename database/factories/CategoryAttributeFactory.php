<?php

namespace Database\Factories;

use App\Models\CategoryAttribute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CategoryAttribute>
 */
class CategoryAttributeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = [
            'text',
            'textarea',
            'number',
            'select',
            'multi_select',
            'boolean',
        ];

        return [
            'category_id' => Category::factory(),
            'name' => fake()->word(),
            'slug' => fake()->unique()->slug(),
            'input_type' => fake()->randomElement($types),
            'options' => null,
            'validation_rules' => null,
            'is_required' => false,
            'is_filterable' => false,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }
}
