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
        Schema::create('webhooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->string('source')->index(); // e.g., 'booking.com'
            $table->string('event_type')->index(); // e.g., 'booking.created'
            $table->json('payload');
            $table->string('reference_id'); 
            $table->enum('status', ['pending', 'processed', 'failed'])->default('pending')->index();
            $table->integer('retries')->default(0);
            $table->text('error_message')->nullable();
            
            // Observability & Metrics
            $table->timestamp('processed_at')->nullable();
            $table->integer('processing_time_ms')->nullable();
            
            // Enterprise Idempotency Constraint
            $table->unique(['source', 'reference_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhooks');
    }
};
