<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->foreignId('county_id')
                ->nullable()
                ->after('user_id')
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
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->dropForeign(['county_id']);
            $table->dropForeign(['sub_county_id']);
            $table->dropForeign(['ward_id']);
            $table->dropForeign(['area_id']);

            $table->dropColumn([
                'county_id',
                'sub_county_id',
                'ward_id',
                'area_id',
            ]);
        });
    }
};
