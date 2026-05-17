<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->decimal('estimated_cost', 10, 2)->default(0.00)->after('priority');
            $table->decimal('actual_cost', 10, 2)->default(0.00)->after('estimated_cost');
            $table->integer('time_spent_minutes')->default(0)->after('actual_cost');
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropColumn(['estimated_cost', 'actual_cost', 'time_spent_minutes']);
        });
    }
};
