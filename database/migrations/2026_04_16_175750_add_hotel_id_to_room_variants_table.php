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
        Schema::table('room_variants', function (Blueprint $table) {
            if (!Schema::hasColumn('room_variants', 'hotel_id')) {
                $table->foreignId('hotel_id')->after('room_id')->nullable()->constrained()->onDelete('cascade');
            }
        });

        // Data migration: sync hotel_id from rooms table using SQLite-compatible subquery
        DB::table('room_variants')->update([
            'hotel_id' => DB::table('rooms')
                ->whereColumn('rooms.id', 'room_variants.room_id')
                ->select('hotel_id')
                ->limit(1)
        ]);
            
        // Make non-nullable after sync
        Schema::table('room_variants', function (Blueprint $table) {
            $table->foreignId('hotel_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_variants', function (Blueprint $table) {
            $table->dropForeign(['hotel_id']);
            $table->dropColumn('hotel_id');
        });
    }
};
