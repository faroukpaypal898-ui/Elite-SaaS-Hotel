<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 1 — Database Performance & Security Indexes
     *
     * These composite indexes serve two purposes:
     *
     * 1. PERFORMANCE: HotelScope runs on every query. Having (hotel_id, <common_filter>)
     *    as a composite index means MySQL can resolve WHERE hotel_id = X AND status = Y
     *    in a single B-tree lookup instead of a full table scan.
     *
     * 2. SECURITY SIGNAL: Explicit indexes make the multi-tenant boundary visible
     *    at the DB schema level. Any DBA reviewing the schema will immediately see
     *    that hotel_id is a first-class isolation boundary.
     */
    public function up(): void
    {
        // Bookings — most queried table in the system
        Schema::table('bookings', function (Blueprint $table) {
            // Used by: AvailabilityService::hasConflict() — the most critical query
            $table->index(['room_variant_id', 'status', 'check_in', 'check_out'],
                          'idx_bookings_availability');

            // Used by: HotelScope + admin bookings list
            $table->index(['hotel_id', 'status'], 'idx_bookings_hotel_status');

            // Used by: AccountingService — "has this booking been journaled?"
            $table->index(['hotel_id', 'payment_status'], 'idx_bookings_hotel_payment');
        });

        // Room Variants — locked during bookings, queried for availability
        Schema::table('room_variants', function (Blueprint $table) {
            $table->index(['hotel_id', 'status'], 'idx_variants_hotel_status');
        });

        // Activity Logs — queried for audit views, filtered by hotel + action
        Schema::table('activity_logs', function (Blueprint $table) {
            // Add hotel_id if it's missing (was added in a later migration)
            if (Schema::hasColumn('activity_logs', 'hotel_id')) {
                $table->index(['hotel_id', 'action'], 'idx_activity_hotel_action');
            }
        });

        // Journal Entries — queried for Finance Dashboard by hotel + date
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->index(['hotel_id', 'date'], 'idx_journal_hotel_date');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('idx_bookings_availability');
            $table->dropIndex('idx_bookings_hotel_status');
            $table->dropIndex('idx_bookings_hotel_payment');
        });

        Schema::table('room_variants', function (Blueprint $table) {
            $table->dropIndex('idx_variants_hotel_status');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            if (Schema::hasIndex('activity_logs', 'idx_activity_hotel_action')) {
                $table->dropIndex('idx_activity_hotel_action');
            }
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropIndex('idx_journal_hotel_date');
        });
    }
};
