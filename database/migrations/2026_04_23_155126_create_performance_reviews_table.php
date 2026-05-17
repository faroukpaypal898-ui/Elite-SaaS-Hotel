<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_profile_id');
            $table->unsignedBigInteger('hotel_id');
            $table->unsignedBigInteger('reviewer_id');
            
            $table->string('period_label'); // e.g. "Q1-2026"
            $table->date('review_date');
            
            $table->tinyInteger('punctuality_score'); // 1-10
            $table->tinyInteger('productivity_score'); // 1-10
            $table->tinyInteger('teamwork_score'); // 1-10
            $table->tinyInteger('attitude_score'); // 1-10
            $table->decimal('overall_score', 3, 2);
            
            $table->text('strengths')->nullable();
            $table->text('improvements')->nullable();
            $table->text('goals_next_period')->nullable();
            
            $table->boolean('is_shared_with_employee')->default(false);
            $table->dateTime('shared_at')->nullable();
            $table->boolean('employee_acknowledged')->default(false);
            $table->dateTime('acknowledged_at')->nullable();
            
            $table->timestamps();

            $table->foreign('employee_profile_id')->references('id')->on('employee_profiles')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->foreign('reviewer_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
    }
};
