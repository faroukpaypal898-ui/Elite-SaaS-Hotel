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
        Schema::create('room_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_variant_id')->constrained()->onDelete('cascade');
            $table->foreignId('channel_id')->constrained()->onDelete('cascade');
            
            $table->string('external_room_id')->nullable();
            $table->string('external_rate_id')->nullable();
            
            $table->boolean('sync_active')->default(true);
            $table->json('last_sync_details')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            
            $table->timestamps();
            
            // Unique mapping per variant per channel
            $table->unique(['room_variant_id', 'channel_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_mappings');
    }
};
