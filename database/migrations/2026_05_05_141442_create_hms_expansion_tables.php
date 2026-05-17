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
        // 1. Maintenance Tickets
        Schema::create('maintenance_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->morphs('maintainable'); // Can be a room, a common area, or an asset
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('priority', ['low', 'medium', 'high', 'emergency'])->default('medium');
            $table->enum('status', ['open', 'in_progress', 'resolved', 'closed'])->default('open');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('reported_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        // 2. Guest Requests (Concierge)
        Schema::create('guest_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // Guest user
            $table->string('type'); // e.g., 'housekeeping', 'transport', 'dining', 'other'
            $table->string('title');
            $table->text('details')->nullable();
            $table->enum('status', ['pending', 'assigned', 'completed', 'cancelled'])->default('pending');
            $table->enum('priority', ['normal', 'urgent'])->default('normal');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 3. Security Incidents
        Schema::create('security_incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('location')->nullable();
            $table->dateTime('incident_time');
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('low');
            $table->foreignId('reported_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // 4. Spa & Wellness Appointments
        Schema::create('spa_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('service_name');
            $table->dateTime('appointment_time');
            $table->integer('duration_minutes')->default(60);
            $table->foreignId('therapist_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['booked', 'confirmed', 'completed', 'no_show', 'cancelled'])->default('booked');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->timestamps();
        });

        // 5. Event & Banquet Bookings
        Schema::create('event_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('event_name');
            $table->string('venue_name'); // e.g., 'Grand Ballroom'
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->integer('estimated_guests')->nullable();
            $table->enum('status', ['inquiry', 'confirmed', 'completed', 'cancelled'])->default('inquiry');
            $table->decimal('quoted_amount', 12, 2)->default(0.00);
            $table->text('requirements')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_bookings');
        Schema::dropIfExists('spa_appointments');
        Schema::dropIfExists('security_incidents');
        Schema::dropIfExists('guest_requests');
        Schema::dropIfExists('maintenance_tickets');
    }
};
