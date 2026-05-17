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
        Schema::create('channel_room_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->foreignId('channel_connection_id')->constrained()->onDelete('cascade');
            $table->string('channel_room_id'); // Remote ID from OTA
            $table->string('channel_room_type_code')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unique(['room_id', 'channel_connection_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('channel_room_mappings');
    }
};
