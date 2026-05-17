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
        Schema::create('channels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed basic channels
        DB::table('channels')->insert([
            ['name' => 'Booking.com', 'slug' => 'booking_com', 'is_active' => true, 'created_at' => now()],
            ['name' => 'Expedia', 'slug' => 'expedia', 'is_active' => true, 'created_at' => now()],
            ['name' => 'Airbnb', 'slug' => 'airbnb', 'is_active' => true, 'created_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('channels');
    }
};
