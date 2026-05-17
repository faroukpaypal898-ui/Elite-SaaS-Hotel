<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_profile_id');
            $table->unsignedBigInteger('hotel_id');
            $table->unsignedBigInteger('branch_id');
            
            $table->date('attendance_date');
            $table->time('expected_clock_in')->nullable();
            $table->time('expected_clock_out')->nullable();
            
            $table->dateTime('clock_in')->nullable();
            $table->dateTime('clock_out')->nullable();
            
            $table->integer('break_minutes')->default(0);
            $table->integer('late_minutes')->default(0);
            $table->integer('early_departure_minutes')->default(0);
            $table->integer('overtime_minutes')->default(0);
            
            $table->string('status'); // present/late/absent/on_leave/half_day/day_off/holiday
            $table->string('clock_in_method')->nullable(); // manual/pin/qr
            $table->string('clock_out_method')->nullable(); // manual/pin/qr
            
            $table->unsignedBigInteger('logged_by')->nullable(); // for manual logs
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('employee_profile_id')->references('id')->on('employee_profiles')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('logged_by')->references('id')->on('users')->onDelete('set null');
            
            $table->unique(['employee_profile_id', 'attendance_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_logs');
    }
};
