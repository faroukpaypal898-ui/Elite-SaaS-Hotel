<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_profile_id');
            $table->unsignedBigInteger('hotel_id');
            
            $table->string('type'); // annual/sick/emergency/unpaid/maternity/paternity
            $table->date('from_date');
            $table->date('to_date');
            $table->decimal('total_days', 8, 2);
            $table->text('reason')->nullable();
            
            $table->string('status')->default('pending'); // pending/dept_approved/hr_approved/admin_approved/rejected
            
            // Approval Chain
            $table->unsignedBigInteger('dept_manager_id')->nullable();
            $table->dateTime('dept_approved_at')->nullable();
            $table->text('dept_notes')->nullable();
            
            $table->unsignedBigInteger('hr_manager_id')->nullable();
            $table->dateTime('hr_approved_at')->nullable();
            $table->text('hr_notes')->nullable();
            
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->dateTime('admin_approved_at')->nullable();
            $table->text('admin_notes')->nullable();
            
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            
            $table->boolean('affects_payroll')->default(true);
            $table->timestamps();

            $table->foreign('employee_profile_id')->references('id')->on('employee_profiles')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->foreign('dept_manager_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('hr_manager_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('admin_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('rejected_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
