<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('department_branch_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hotel_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('department_id');
            
            $table->json('kpi_metrics')->nullable(); // [{metric, target, unit}]
            $table->integer('late_threshold_minutes')->default(15);
            $table->decimal('overtime_rate_multiplier', 5, 2)->default(1.5);
            $table->timestamps();

            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('department_branch_settings');
    }
};
