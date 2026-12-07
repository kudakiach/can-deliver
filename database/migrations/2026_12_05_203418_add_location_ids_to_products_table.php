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
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('county_id')
                ->nullable()
                ->constrained('counties')
                ->restrictOnDelete();

            $table->foreignId('sub_county_id')
                ->nullable()
                ->constrained('sub_counties')
                ->restrictOnDelete();

            $table->foreignId('ward_id')
                ->nullable()
                ->constrained('wards')
                ->restrictOnDelete();

            $table->foreignId('area_id')
                ->nullable()
                ->constrained('areas')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
