<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 1 Security Hardening:
     *
     * 1. price_breakdown  — freeze per-night prices at booking time
     *                       prevents pricing rule changes from affecting past invoices
     * 2. price_frozen_at  — timestamp of when pricing was locked
     * 3. payment_intent_id — store Stripe/PayPal transaction reference
     *                        UNIQUE ensures idempotency: same payment never recorded twice
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Pricing freeze
            $table->json('price_breakdown')->nullable()->after('base_amount')
                  ->comment('Per-night price breakdown frozen at booking creation time');
            $table->timestamp('price_frozen_at')->nullable()->after('price_breakdown')
                  ->comment('When the price was locked — used for audit and dispute resolution');

            // Payment idempotency
            $table->string('payment_intent_id')->nullable()->unique()->after('payment_status')
                  ->comment('Stripe PaymentIntent or PayPal Order ID — UNIQUE prevents double-processing');

            // Webhook processing
            $table->string('payment_gateway')->nullable()->after('payment_intent_id')
                  ->comment('Which gateway processed the payment: stripe, paypal, bank_transfer');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['price_breakdown', 'price_frozen_at', 'payment_intent_id', 'payment_gateway']);
        });
    }
};
