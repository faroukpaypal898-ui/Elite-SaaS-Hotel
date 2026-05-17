<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE rooms MODIFY COLUMN cleaning_status ENUM('clean', 'dirty', 'maintenance', 'inspected') NOT NULL DEFAULT 'clean'");
        } else {
            Schema::table('rooms', function (Blueprint $table) {
                $table->string('cleaning_status')->default('clean')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE rooms MODIFY COLUMN cleaning_status ENUM('clean', 'dirty', 'maintenance') NOT NULL DEFAULT 'clean'");
    }
};
