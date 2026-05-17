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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('currency_code', 3)->default('USD')->after('total_amount');
            $table->decimal('exchange_rate', 15, 6)->default(1.0)->after('currency_code'); // Rate at time of booking
            $table->decimal('base_amount', 15, 2)->nullable()->after('exchange_rate'); // amount in hotel's base currency
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['currency_code', 'exchange_rate', 'base_amount']);
        });
    }
};
