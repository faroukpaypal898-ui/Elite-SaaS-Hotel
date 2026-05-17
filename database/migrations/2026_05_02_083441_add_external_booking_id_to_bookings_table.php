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
            if (!\Schema::hasColumn('bookings', 'external_booking_id')) {
                $table->string('external_booking_id')->nullable()->after('booking_number');
            }
            if (!\Schema::hasColumn('bookings', 'source')) {
                $table->string('source')->nullable()->default('direct')->after('external_booking_id');
            }
            // Add composite unique only if it doesn't exist
            try {
                $table->unique(['external_booking_id', 'hotel_id'], 'bookings_external_hotel_unique');
            } catch (\Exception $e) {
                // Index may already exist
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            //
        });
    }
};
