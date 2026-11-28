<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $categories = [
                [
                    'name' => 'Electronics',
                    'slug' => 'electronics',
                    'description' => 'Phones, computers and electronic devices.',
                    'sort_order' => 1,
                    'children' => [
                        ['name' => 'Mobile Phones', 'slug' => 'mobile-phones'],
                        ['name' => 'Laptops and Computers', 'slug' => 'laptops-computers'],
                        ['name' => 'Tablets', 'slug' => 'tablets'],
                        ['name' => 'Televisions', 'slug' => 'televisions'],
                        ['name' => 'Cameras', 'slug' => 'cameras'],
                        ['name' => 'Audio Equipment', 'slug' => 'audio-equipment'],
                        ['name' => 'Accessories', 'slug' => 'electronics-accessories'],
                    ],
                ],
                [
                    'name' => 'Vehicles',
                    'slug' => 'vehicles',
                    'description' => 'Cars, motorcycles and commercial vehicles.',
                    'sort_order' => 2,
                    'children' => [
                        ['name' => 'Cars', 'slug' => 'cars'],
                        ['name' => 'Motorcycles', 'slug' => 'motorcycles'],
                        ['name' => 'Trucks and Commercial Vehicles', 'slug' => 'commercial-vehicles'],
                        ['name' => 'Vehicle Parts and Accessories', 'slug' => 'vehicle-parts'],
                    ],
                ],
                [
                    'name' => 'Property',
                    'slug' => 'property',
                    'description' => 'Property for sale and rent.',
                    'sort_order' => 3,
                    'children' => [
                        ['name' => 'Houses', 'slug' => 'houses'],
                        ['name' => 'Apartments', 'slug' => 'apartments'],
                        ['name' => 'Commercial Property', 'slug' => 'commercial-property'],
                        ['name' => 'Land and Plots', 'slug' => 'land-plots'],
                    ],
                ],
                [
                    'name' => 'Fashion',
                    'slug' => 'fashion',
                    'description' => 'Clothing, shoes and fashion accessories.',
                    'sort_order' => 4,
                    'children' => [
                        ['name' => "Men's Clothing", 'slug' => 'mens-clothing'],
                        ['name' => "Women's Clothing", 'slug' => 'womens-clothing'],
                        ['name' => 'Shoes', 'slug' => 'shoes'],
                        ['name' => 'Bags and Accessories', 'slug' => 'bags-accessories'],
                        ['name' => 'Watches and Jewellery', 'slug' => 'watches-jewellery'],
                    ],
                ],
                [
                    'name' => 'Home and Furniture',
                    'slug' => 'home-furniture',
                    'description' => 'Furniture, appliances and household goods.',
                    'sort_order' => 5,
                    'children' => [
                        ['name' => 'Furniture', 'slug' => 'furniture'],
                        ['name' => 'Home Appliances', 'slug' => 'home-appliances'],
                        ['name' => 'Kitchen Equipment', 'slug' => 'kitchen-equipment'],
                        ['name' => 'Home Decor', 'slug' => 'home-decor'],
                    ],
                ],
                [
                    'name' => 'Jobs and Services',
                    'slug' => 'jobs-services',
                    'description' => 'Employment opportunities and professional services.',
                    'sort_order' => 6,
                    'children' => [
                        ['name' => 'Jobs', 'slug' => 'jobs'],
                        ['name' => 'Professional Services', 'slug' => 'professional-services'],
                        ['name' => 'Repairs and Maintenance', 'slug' => 'repairs-maintenance'],
                        ['name' => 'Education and Training', 'slug' => 'education-training'],
                    ],
                ],
            ];

            foreach ($categories as $categoryData) {
                $children = $categoryData['children'];

                unset($categoryData['children']);

                $parent = Category::updateOrCreate(
                    ['slug' => $categoryData['slug']],
                    array_merge($categoryData, [
                        'parent_id' => null,
                        'is_active' => true,
                    ])
                );

                foreach ($children as $index => $child) {
                    Category::updateOrCreate(
                        ['slug' => $child['slug']],
                        [
                            'parent_id' => $parent->id,
                            'name' => $child['name'],
                            'description' => null,
                            'sort_order' => $index + 1,
                            'is_active' => true,
                        ]
                    );
                }
            }
        });
    }
}
