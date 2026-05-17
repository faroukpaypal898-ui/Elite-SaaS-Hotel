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
        Schema::create('hotel_channel_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('channel_id')->constrained()->onDelete('cascade');
            
            $table->string('channel_hotel_id')->nullable(); // e.g. Booking.com Hotel ID
            $table->json('credentials')->nullable(); // API keys etc
            
            $table->boolean('is_connected')->default(false);
            $table->timestamps();

            $table->unique(['hotel_id', 'channel_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_channel_settings');
    }
};
