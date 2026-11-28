<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       // 1. Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['parent_id', 'is_active']);
        });

        // 2. Category Attributes
        Schema::create('category_attributes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('name', 100);
            $table->string('slug', 120);
            $table->string('input_type', 30);

            $table->json('options')->nullable();
            $table->json('validation_rules')->nullable();

            $table->boolean('is_required')->default(false);
            $table->boolean('is_filterable')->default(false);
            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
            $table->index(['category_id', 'is_active']);
        });

        // 3. Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('title', 180);
            $table->string('slug', 220)->unique();
            $table->longText('description');

            $table->decimal('price', 12, 2)->nullable();
            $table->char('currency', 3)->default('KES');
            $table->string('price_type', 30)->default('fixed');
            $table->string('condition', 30)->nullable();

            $table->string('status', 30)->default('draft');

            $table->string('county', 100)->nullable();
            $table->string('town', 100)->nullable();
            $table->string('area', 150)->nullable();

            $table->string('availability_status', 30)
                ->default('available')
              
                ->index();

            $table->json('contact_preferences')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('rejection_reason')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->unsignedBigInteger('views_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['county', 'town']);
            $table->index(['status', 'published_at']);

            
        });

        // 4. Product Images
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->string('image_path');
            $table->string('disk', 50)->default('public');
            $table->string('alt_text')->nullable();

            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('sort_order')->default(0);

            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->string('mime_type', 100)->nullable();

            $table->timestamps();

            $table->index(['product_id', 'sort_order']);
        });

        // 5. Product Attribute Values
        Schema::create('product_attribute_values', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignId('category_attribute_id')
                ->constrained('category_attributes')
                ->cascadeOnDelete();

            $table->string('value_text', 500)->nullable();
            $table->decimal('value_number', 15, 3)->nullable();
            $table->boolean('value_boolean')->nullable();
            $table->json('value_json')->nullable();

            $table->timestamps();

            $table->unique([
                'product_id',
                'category_attribute_id'
            ]);

            $table->index(
    ['category_attribute_id', 'value_text'],
    'pav_attribute_text_idx'
);

$table->index(
    ['category_attribute_id', 'value_number'],
    'pav_attribute_number_idx'
);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attribute_values');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('category_attributes');
        Schema::dropIfExists('categories');
    }
};
