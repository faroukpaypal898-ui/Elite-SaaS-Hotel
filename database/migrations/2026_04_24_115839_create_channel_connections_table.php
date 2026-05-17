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
        Schema::create('channel_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->enum('channel', ['booking_com', 'expedia', 'airbnb'])->index();
            $table->string('api_key')->nullable();
            $table->json('credentials')->nullable();
            $table->enum('status', ['active', 'inactive', 'error'])->default('inactive');
            $table->timestamp('last_sync_at')->nullable();
            $table->integer('circuit_failures')->default(0);
            $table->timestamp('circuit_opened_at')->nullable();
            $table->unique(['hotel_id', 'channel']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('channel_connections');
    }
};
