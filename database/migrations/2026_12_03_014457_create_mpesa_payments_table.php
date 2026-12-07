<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mpesa_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('ad_promotion_id')
                ->constrained('ad_promotions')
                ->cascadeOnDelete();

            $table->string('phone_number', 15);
            $table->unsignedInteger('amount');

            $table->string('merchant_request_id')->nullable();
            $table->string('checkout_request_id')->unique()->nullable();

            $table->string('mpesa_receipt_number')->nullable()->unique();

            $table->enum('status', [
                'pending',
                'completed',
                'failed',
            ])->default('pending');

            $table->text('result_description')->nullable();
            $table->json('callback_response')->nullable();

            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mpesa_payments');
    }
};