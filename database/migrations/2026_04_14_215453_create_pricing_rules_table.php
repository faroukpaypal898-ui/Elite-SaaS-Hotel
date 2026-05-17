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
        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->onDelete('cascade');
            $table->string('name');
            $table->enum('type', ['season', 'weekend', 'occupancy', 'special_event'])->default('season');
            $table->enum('adjustment_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('adjustment_value', 10, 2); // Can be negative for discount, positive for premium
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('min_occupancy_percentage')->nullable(); // For occupancy type
            $table->integer('max_occupancy_percentage')->nullable(); // For occupancy type
            $table->integer('priority')->default(0); // Higher overrides lower if overlapping
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_rules');
    }
};
