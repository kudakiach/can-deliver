<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;
use App\Models\CategoryAttribute;

use Illuminate\Support\Facades\DB;

class CategoryAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $attributes = [

                // =========================
                // ELECTRONICS (PARENT)
                // =========================
                'electronics' => [
                    [
                        'name' => 'Brand',
                        'slug' => 'brand',
                        'input_type' => 'select',
                        'options' => [
                            'Samsung', 'Apple', 'Tecno', 'Infinix',
                            'Xiaomi', 'HP', 'Dell', 'Lenovo',
                            'Sony', 'LG', 'Other'
                        ],
                        'is_filterable' => true,
                        'is_required' => false,
                    ],
                    [
                        'name' => 'Condition',
                        'slug' => 'condition',
                        'input_type' => 'select',
                        'options' => ['New', 'Used', 'Refurbished'],
                        'is_filterable' => true,
                        'is_required' => true,
                    ],
                ],

                // MOBILE PHONES
                'mobile-phones' => [
                    [
                        'name' => 'Model',
                        'slug' => 'model',
                        'input_type' => 'text',
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'RAM',
                        'slug' => 'ram',
                        'input_type' => 'select',
                        'options' => ['2GB', '3GB', '4GB', '6GB', '8GB', '12GB', '16GB'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Storage',
                        'slug' => 'storage',
                        'input_type' => 'select',
                        'options' => ['16GB', '32GB', '64GB', '128GB', '256GB', '512GB', '1TB'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Colour',
                        'slug' => 'colour',
                        'input_type' => 'select',
                        'options' => ['Black', 'White', 'Blue', 'Gold', 'Silver', 'Green', 'Other'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Network',
                        'slug' => 'network',
                        'input_type' => 'multi_select',
                        'options' => ['4G', '5G', '3G'],
                        'is_filterable' => true,
                    ],
                ],

                // LAPTOPS
                'laptops-computers' => [
                    [
                        'name' => 'Processor',
                        'slug' => 'processor',
                        'input_type' => 'select',
                        'options' => ['Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'Intel Core i9', 'AMD Ryzen 3', 'AMD Ryzen 5', 'AMD Ryzen 7', 'Apple M1', 'Apple M2', 'Apple M3', 'Other'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'RAM',
                        'slug' => 'ram',
                        'input_type' => 'select',
                        'options' => ['4GB', '8GB', '16GB', '32GB', '64GB'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Storage',
                        'slug' => 'storage',
                        'input_type' => 'select',
                        'options' => ['128GB SSD', '256GB SSD', '512GB SSD', '1TB SSD', '1TB HDD', '2TB HDD'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Screen Size',
                        'slug' => 'screen-size',
                        'input_type' => 'select',
                        'options' => ['11 inch', '13 inch', '14 inch', '15.6 inch', '16 inch', '17 inch'],
                        'is_filterable' => true,
                    ],
                ],

                // TELEVISIONS
                'televisions' => [
                    [
                        'name' => 'Screen Size',
                        'slug' => 'screen-size',
                        'input_type' => 'select',
                        'options' => ['32 inch', '40 inch', '43 inch', '50 inch', '55 inch', '65 inch', '75 inch'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Display Type',
                        'slug' => 'display-type',
                        'input_type' => 'select',
                        'options' => ['LED', 'OLED', 'QLED', 'Mini LED'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Smart TV',
                        'slug' => 'smart-tv',
                        'input_type' => 'boolean',
                        'is_filterable' => true,
                    ],
                ],

                // =========================
                // VEHICLES
                // =========================
                'vehicles' => [
                    [
                        'name' => 'Condition',
                        'slug' => 'condition',
                        'input_type' => 'select',
                        'options' => ['New', 'Used'],
                        'is_filterable' => true,
                        'is_required' => true,
                    ],
                ],

                // CARS
                'cars' => [
                    [
                        'name' => 'Make',
                        'slug' => 'make',
                        'input_type' => 'select',
                        'options' => ['Toyota', 'Nissan', 'Mazda', 'Subaru', 'Honda', 'Mercedes-Benz', 'BMW', 'Volkswagen', 'Mitsubishi', 'Other'],
                        'is_filterable' => true,
                        'is_required' => true,
                    ],
                    [
                        'name' => 'Model',
                        'slug' => 'model',
                        'input_type' => 'text',
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Year',
                        'slug' => 'year',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 1950, 'max' => 2035],
                        'is_filterable' => true,
                        'is_required' => true,
                    ],
                    [
                        'name' => 'Mileage (KM)',
                        'slug' => 'mileage',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 0],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Transmission',
                        'slug' => 'transmission',
                        'input_type' => 'select',
                        'options' => ['Automatic', 'Manual'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Fuel Type',
                        'slug' => 'fuel-type',
                        'input_type' => 'select',
                        'options' => ['Petrol', 'Diesel', 'Hybrid', 'Electric'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Engine Capacity (CC)',
                        'slug' => 'engine-capacity',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 50],
                        'is_filterable' => true,
                    ],
                ],

                // MOTORCYCLES
                'motorcycles' => [
                    [
                        'name' => 'Make',
                        'slug' => 'make',
                        'input_type' => 'text',
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Engine Capacity (CC)',
                        'slug' => 'engine-capacity',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 50],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Year',
                        'slug' => 'year',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 1950, 'max' => 2035],
                        'is_filterable' => true,
                    ],
                ],

                // =========================
                // PROPERTY
                // =========================
                'property' => [
                    [
                        'name' => 'Listing Type',
                        'slug' => 'listing-type',
                        'input_type' => 'select',
                        'options' => ['For Sale', 'For Rent'],
                        'is_filterable' => true,
                        'is_required' => true,
                    ],
                ],

                'houses' => [
                    [
                        'name' => 'Bedrooms',
                        'slug' => 'bedrooms',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 0, 'max' => 50],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Bathrooms',
                        'slug' => 'bathrooms',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 0, 'max' => 50],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Property Size (sqm)',
                        'slug' => 'property-size',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 1],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Furnished',
                        'slug' => 'furnished',
                        'input_type' => 'boolean',
                        'is_filterable' => true,
                    ],
                ],

                'apartments' => [
                    [
                        'name' => 'Bedrooms',
                        'slug' => 'bedrooms',
                        'input_type' => 'number',
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Bathrooms',
                        'slug' => 'bathrooms',
                        'input_type' => 'number',
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Furnished',
                        'slug' => 'furnished',
                        'input_type' => 'boolean',
                        'is_filterable' => true,
                    ],
                ],

                'land-plots' => [
                    [
                        'name' => 'Land Size',
                        'slug' => 'land-size',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 1],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Land Size Unit',
                        'slug' => 'land-size-unit',
                        'input_type' => 'select',
                        'options' => ['Acres', 'Hectares', 'Square Metres'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Title Deed Available',
                        'slug' => 'title-deed',
                        'input_type' => 'boolean',
                        'is_filterable' => true,
                    ],
                ],

                // =========================
                // FASHION
                // =========================
                'fashion' => [
                    [
                        'name' => 'Brand',
                        'slug' => 'brand',
                        'input_type' => 'text',
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Colour',
                        'slug' => 'colour',
                        'input_type' => 'text',
                        'is_filterable' => true,
                    ],
                ],

                'mens-clothing' => [
                    [
                        'name' => 'Size',
                        'slug' => 'size',
                        'input_type' => 'select',
                        'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Material',
                        'slug' => 'material',
                        'input_type' => 'text',
                    ],
                ],

                'womens-clothing' => [
                    [
                        'name' => 'Size',
                        'slug' => 'size',
                        'input_type' => 'select',
                        'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Material',
                        'slug' => 'material',
                        'input_type' => 'text',
                    ],
                ],

                'shoes' => [
                    [
                        'name' => 'Shoe Size',
                        'slug' => 'shoe-size',
                        'input_type' => 'select',
                        'options' => ['36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Gender',
                        'slug' => 'gender',
                        'input_type' => 'select',
                        'options' => ['Men', 'Women', 'Unisex', 'Children'],
                        'is_filterable' => true,
                    ],
                ],

                // =========================
                // HOME & FURNITURE
                // =========================
                'furniture' => [
                    [
                        'name' => 'Material',
                        'slug' => 'material',
                        'input_type' => 'select',
                        'options' => ['Wood', 'Metal', 'Plastic', 'Glass', 'Leather', 'Fabric'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Furniture Type',
                        'slug' => 'furniture-type',
                        'input_type' => 'select',
                        'options' => ['Sofa', 'Bed', 'Table', 'Chair', 'Wardrobe', 'Cabinet', 'Other'],
                        'is_filterable' => true,
                    ],
                ],

                'home-appliances' => [
                    [
                        'name' => 'Appliance Type',
                        'slug' => 'appliance-type',
                        'input_type' => 'select',
                        'options' => ['Refrigerator', 'Washing Machine', 'Microwave', 'Cooker', 'Air Conditioner', 'Other'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Energy Rating',
                        'slug' => 'energy-rating',
                        'input_type' => 'text',
                        'is_filterable' => false,
                    ],
                ],

                // =========================
                // JOBS & SERVICES
                // =========================
                'jobs' => [
                    [
                        'name' => 'Employment Type',
                        'slug' => 'employment-type',
                        'input_type' => 'select',
                        'options' => ['Full Time', 'Part Time', 'Contract', 'Internship', 'Temporary'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Experience Level',
                        'slug' => 'experience-level',
                        'input_type' => 'select',
                        'options' => ['Entry Level', 'Mid Level', 'Senior', 'Manager'],
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Salary',
                        'slug' => 'salary',
                        'input_type' => 'number',
                        'is_filterable' => true,
                    ],
                ],

                'professional-services' => [
                    [
                        'name' => 'Service Type',
                        'slug' => 'service-type',
                        'input_type' => 'text',
                        'is_filterable' => true,
                    ],
                    [
                        'name' => 'Years of Experience',
                        'slug' => 'years-experience',
                        'input_type' => 'number',
                        'validation_rules' => ['min' => 0],
                        'is_filterable' => true,
                    ],
                ],

                'repairs-maintenance' => [
                    [
                        'name' => 'Repair Type',
                        'slug' => 'repair-type',
                        'input_type' => 'text',
                        'is_filterable' => true,
                    ],
                ],
            ];

            foreach ($attributes as $categorySlug => $categoryAttributes) {
                $category = Category::where('slug', $categorySlug)->first();

                if (!$category) {
                    throw new \RuntimeException(
                        "Category not found: {$categorySlug}. Run CategorySeeder first."
                    );
                }

                foreach ($categoryAttributes as $index => $attribute) {
                    $attribute['options'] = $attribute['options'] ?? null;
                    $attribute['validation_rules'] =
                        $attribute['validation_rules'] ?? null;

                    CategoryAttribute::updateOrCreate(
                        [
                            'category_id' => $category->id,
                            'slug' => $attribute['slug'],
                        ],
                        array_merge($attribute, [
                            'is_required' => $attribute['is_required'] ?? false,
                            'is_filterable' => $attribute['is_filterable'] ?? false,
                            'is_active' => true,
                            'sort_order' => $index + 1,
                        ])
                    );
                }
            }
        });
    }
}
