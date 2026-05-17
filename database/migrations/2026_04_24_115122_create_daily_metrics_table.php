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
        Schema::create('daily_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->date('date')->index();
            $table->decimal('total_revenue', 15, 2)->default(0);
            $table->integer('rooms_sold')->default(0);
            $table->integer('available_rooms')->default(0);
            $table->decimal('revpar', 10, 2)->default(0);
            $table->decimal('adr', 10, 2)->default(0);
            $table->decimal('occupancy_rate', 5, 2)->default(0);
            $table->unique(['hotel_id', 'date']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_metrics');
    }
};
