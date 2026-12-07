<?php
namespace Database\Seeders;

use App\Models\PromotionPackage;
use Illuminate\Database\Seeder;

class PromotionPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Basic Promotion',
                'slug' => 'basic-promotion',
                'description' => 'Promote your listing for 3 days.',
                'points_cost' => 200,
                'duration_days' => 3,
                'sort_order' => 1,
            ],
            [
                'name' => 'Standard Promotion',
                'slug' => 'standard-promotion',
                'description' => 'Promote your listing for 7 days.',
                'points_cost' => 500,
                'duration_days' => 7,
                'sort_order' => 2,
            ],
            [
                'name' => 'Premium Promotion',
                'slug' => 'premium-promotion',
                'description' => 'Promote your listing for 14 days.',
                'points_cost' => 1000,
                'duration_days' => 14,
                'sort_order' => 3,
            ],
        ];

        foreach ($packages as $package) {
            PromotionPackage::updateOrCreate(
                ['slug' => $package['slug']],
                $package + ['is_active' => true]
            );
        }
    }
}