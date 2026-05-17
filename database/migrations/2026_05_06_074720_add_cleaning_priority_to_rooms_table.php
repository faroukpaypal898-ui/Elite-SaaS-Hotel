<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->integer('cleaning_priority')->default(0)->after('cleaning_status'); // 0 = normal, Higher = More urgent
            $table->text('hk_notes')->nullable()->after('cleaning_priority');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['cleaning_priority', 'hk_notes']);
        });
    }
};
