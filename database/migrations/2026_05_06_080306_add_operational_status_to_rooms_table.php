<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->enum('operational_status', [
                'available', 
                'occupied', 
                'dirty', 
                'out_of_order', 
                'maintenance'
            ])->default('available')->after('cleaning_status');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('operational_status');
        });
    }
};
