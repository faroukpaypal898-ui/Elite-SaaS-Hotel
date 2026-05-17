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
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., 'stripe'
            $table->string('display_name'); // e.g., 'Stripe Credit Card'
            $table->boolean('is_active')->default(false);
            $table->text('credentials')->nullable(); // JSON encrypted API keys
            $table->string('environment')->default('sandbox'); // 'sandbox' or 'production'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
