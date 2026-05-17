<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // attendance_logs: most frequent query pattern is hotel+date (daily report)
        // and employee+date (individual lookups in PayrollCalculator)
        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->index(['hotel_id', 'attendance_date'], 'idx_attendance_hotel_date');
            $table->index(['employee_profile_id', 'attendance_date'], 'idx_attendance_emp_date');
        });

        // payroll_records: filtered by hotel + period (month/year) in index & generate
        Schema::table('payroll_records', function (Blueprint $table) {
            $table->index(['hotel_id', 'period_year', 'period_month'], 'idx_payroll_hotel_period');
        });

        // leave_requests: filtered by employee + status in LeaveService
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->index(['employee_profile_id', 'status'], 'idx_leave_emp_status');
            $table->index(['hotel_id', 'status'], 'idx_leave_hotel_status');
        });

        // employee_profiles: frequent filter by hotel + is_active
        Schema::table('employee_profiles', function (Blueprint $table) {
            $table->index(['hotel_id', 'is_active'], 'idx_employees_hotel_active');
        });

        // performance_reviews: filtered by hotel for avg() queries
        Schema::table('performance_reviews', function (Blueprint $table) {
            $table->index(['hotel_id'], 'idx_performance_hotel');
        });
    }

    public function down(): void
    {
        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->dropIndex('idx_attendance_hotel_date');
            $table->dropIndex('idx_attendance_emp_date');
        });
        Schema::table('payroll_records', function (Blueprint $table) {
            $table->dropIndex('idx_payroll_hotel_period');
        });
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropIndex('idx_leave_emp_status');
            $table->dropIndex('idx_leave_hotel_status');
        });
        Schema::table('employee_profiles', function (Blueprint $table) {
            $table->dropIndex('idx_employees_hotel_active');
        });
        Schema::table('performance_reviews', function (Blueprint $table) {
            $table->dropIndex('idx_performance_hotel');
        });
    }
};
