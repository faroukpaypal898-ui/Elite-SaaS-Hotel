<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Loyalty Tier system to Users.
     * 
     * Tiers:
     * - basic: 0 - 500 points (1x multiplier)
     * - silver: 501 - 2000 points (1.2x multiplier)
     * - gold: 2001 - 5000 points (1.5x multiplier)
     * - platinum: 5000+ points (2x multiplier)
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('loyalty_tier')->default('basic')->after('loyalty_points_balance');
            $table->decimal('loyalty_points_total_earned', 12, 2)->default(0)->after('loyalty_tier');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['loyalty_tier', 'loyalty_points_total_earned']);
        });
    }
};
