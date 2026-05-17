<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->unsignedBigInteger('hotel_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('department_id');
            
            $table->text('national_id'); // AES encrypted
            $table->string('job_title');
            $table->string('employment_type'); // full_time/part_time/contract/seasonal
            $table->date('hire_date');
            $table->date('probation_end_date')->nullable();
            $table->date('contract_end_date')->nullable();
            
            $table->decimal('base_salary', 10, 2);
            $table->string('salary_currency');
            $table->string('salary_cycle'); // monthly/biweekly/weekly
            $table->text('bank_account_details'); // AES encrypted JSON
            
            $table->string('emergency_contact_name');
            $table->string('emergency_contact_phone');
            $table->string('profile_photo')->nullable();
            $table->text('bio')->nullable();
            
            $table->decimal('annual_leave_balance', 8, 2)->default(21);
            $table->decimal('sick_leave_balance', 8, 2)->default(14);
            $table->string('employee_code')->unique();
            $table->string('pin_code')->nullable(); // hashed
            $table->string('qr_token')->nullable(); // uuid/token
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
            
            $table->index(['hotel_id', 'branch_id']);
            $table->index(['hotel_id', 'department_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_profiles');
    }
};
