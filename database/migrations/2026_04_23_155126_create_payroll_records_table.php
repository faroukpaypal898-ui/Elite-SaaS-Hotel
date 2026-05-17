<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_profile_id');
            $table->unsignedBigInteger('hotel_id');
            $table->unsignedBigInteger('branch_id');
            
            $table->tinyInteger('period_month');
            $table->smallInteger('period_year');
            
            $table->integer('total_work_days');
            $table->integer('present_days');
            $table->integer('absent_days');
            $table->integer('late_minutes_total');
            $table->integer('overtime_minutes_total');
            $table->decimal('leave_days_paid', 8, 2);
            $table->decimal('leave_days_unpaid', 8, 2);
            
            $table->decimal('base_salary', 10, 2);
            $table->string('salary_currency');
            $table->json('allowances')->nullable(); // [{name, amount}]
            $table->decimal('overtime_amount', 10, 2);
            
            $table->decimal('deduction_absence', 10, 2);
            $table->decimal('deduction_late', 10, 2);
            $table->json('deductions_other')->nullable(); // [{name, amount, reason}]
            
            $table->decimal('gross_salary', 10, 2);
            $table->decimal('total_deductions', 10, 2);
            $table->decimal('net_salary', 10, 2);
            
            $table->string('status'); // draft/reviewed/approved/paid
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->date('payment_date')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('payment_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('employee_profile_id')->references('id')->on('employee_profiles')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            
            $table->unique(['employee_profile_id', 'period_month', 'period_year'], 'payroll_unique_period');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_records');
    }
};
