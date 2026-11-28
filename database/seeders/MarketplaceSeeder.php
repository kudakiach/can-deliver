<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $categories = Category::whereNotNull('parent_id')->get();

        if ($users->isEmpty() || $categories->isEmpty()) {
            return;
        }

        foreach (range(1, 50) as $i) {
            $product = Product::factory()->create([
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
            ]);

            // Generate 2–5 product images
            $product->images()->createMany(
                collect(range(1, fake()->numberBetween(2, 5)))
                    ->map(fn ($index) => [
                        'image_path' => 'products/' . fake()->uuid() . '.jpg',
                        'disk' => 'public',
                        'alt_text' => $product->title,
                        'is_primary' => $index === 1,
                        'sort_order' => $index,
                        'size_bytes' => fake()->numberBetween(50000, 2000000),
                        'mime_type' => 'image/jpeg',
                    ])
                    ->all()
            );
        }
    }
}
