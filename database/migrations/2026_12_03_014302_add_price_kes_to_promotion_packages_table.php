<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('promotion_packages', function (Blueprint $table) {
            $table->unsignedInteger('price_kes')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('promotion_packages', function (Blueprint $table) {
            $table->dropColumn('price_kes');
        });
    }
};