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
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->boolean('is_linen')->default(false)->after('category');
            $table->integer('dirty_stock')->default(0)->after('current_stock');
            $table->integer('in_laundry_stock')->default(0)->after('dirty_stock');
            $table->integer('in_rooms_stock')->default(0)->after('in_laundry_stock');
            $table->integer('damaged_stock')->default(0)->after('in_rooms_stock');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropColumn(['is_linen', 'dirty_stock', 'in_laundry_stock', 'in_rooms_stock', 'damaged_stock']);
        });
    }
};
