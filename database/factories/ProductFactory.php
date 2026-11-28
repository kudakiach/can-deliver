<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Samsung Galaxy S24 Ultra',
            'iPhone 15 Pro Max',
            'HP EliteBook Laptop',
            'Toyota Fielder',
            'Mazda CX-5',
            'Modern 3 Bedroom House',
            'Leather Sofa Set',
            'Men Casual Sneakers',
        ]);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::lower(Str::random(6)),
            'description' => fake()->paragraphs(3, true),
            'price' => fake()->randomElement([
                1500, 3500, 7500, 15000,
                25000, 45000, 85000, 150000,
                350000, 750000,
            ]),
            'currency' => 'KES',
            'price_type' => 'fixed',
            'condition' => fake()->randomElement([
                'new',
                'used',
                'refurbished',
            ]),
            'status' => 'published',
            'county' => fake()->randomElement([
                'Nairobi',
                'Kiambu',
                'Mombasa',
                'Nakuru',
                'Kisumu',
                'Machakos',
            ]),
            'town' => fake()->randomElement([
                'Westlands',
                'Thika',
                'CBD',
                'Rongai',
                'Kilimani',
                'Nyali',
            ]),
            'area' => fake()->streetName(),
            'contact_preferences' => [
                'phone' => true,
                'chat' => true,
            ],
            'reviewed_by' => null,
            'rejection_reason' => null,
            'reviewed_at' => now(),
            'published_at' => now(),
            'expires_at' => now()->addDays(30),
            'views_count' => fake()->numberBetween(0, 500),
        ];
    }
}
