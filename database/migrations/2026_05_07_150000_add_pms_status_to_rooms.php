<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adds unified pms_status column to rooms.
 *
 * BACKWARD COMPATIBLE: existing operational_status and cleaning_status columns
 * are preserved. pms_status is the new canonical field.
 *
 * Backfill strategy:
 *   operational_status=available + cleaning_status=clean → VACANT_CLEAN
 *   operational_status=available + cleaning_status=dirty → VACANT_DIRTY
 *   operational_status=available + cleaning_status=inspected → INSPECTED
 *   operational_status=occupied  → OCCUPIED_CLEAN
 *   operational_status=dirty     → VACANT_DIRTY
 *   operational_status=maintenance → MAINTENANCE
 *   operational_status=out_of_order → OUT_OF_ORDER
 *   anything else → VACANT_CLEAN (safe default)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('pms_status', 30)
                ->default('VACANT_CLEAN')
                ->after('operational_status')
                ->comment('Unified PMS room state — App\Models\Enums\RoomStatus');
        });

        // Backfill existing rows from the two legacy columns
        DB::statement("
            UPDATE rooms SET pms_status = CASE
                WHEN operational_status = 'out_of_order'                              THEN 'OUT_OF_ORDER'
                WHEN operational_status = 'maintenance'                               THEN 'MAINTENANCE'
                WHEN operational_status = 'occupied'                                  THEN 'OCCUPIED_CLEAN'
                WHEN operational_status = 'dirty'                                     THEN 'VACANT_DIRTY'
                WHEN operational_status = 'available' AND cleaning_status = 'dirty'   THEN 'VACANT_DIRTY'
                WHEN operational_status = 'available' AND cleaning_status = 'inspected' THEN 'INSPECTED'
                ELSE 'VACANT_CLEAN'
            END
        ");

        // Index for housekeeping dashboard (most common filter)
        Schema::table('rooms', function (Blueprint $table) {
            $table->index(['hotel_id', 'pms_status'], 'rooms_hotel_pms_status_idx');
            $table->index(['branch_id', 'pms_status'], 'rooms_branch_pms_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropIndex('rooms_hotel_pms_status_idx');
            $table->dropIndex('rooms_branch_pms_status_idx');
            $table->dropColumn('pms_status');
        });
    }
};
