<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('seller_type', ['individual', 'business']);
            $table->string('display_name', 150);
            $table->string('profile_photo')->nullable();

            $table->string('business_name', 150)->nullable();
            $table->text('bio')->nullable();

            $table->string('public_phone', 20);
            $table->string('whatsapp_number', 20)->nullable();

            $table->string('county', 100);
            $table->string('town', 100);
            $table->string('area', 100)->nullable();

            $table->json('preferred_contact_methods');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_profiles');
    }
};