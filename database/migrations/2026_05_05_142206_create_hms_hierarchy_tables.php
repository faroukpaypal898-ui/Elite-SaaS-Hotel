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
        Schema::create('job_titles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->integer('level')->default(4); // 1: Executive, 2: Manager, 3: Supervisor, 4: Operational
            $table->text('responsibilities')->nullable();
            $table->timestamps();
        });

        // Add job_title_id to users (department_id might already exist if it was in the departments migration, but let's check)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'department_id')) {
                $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            }
            if (!Schema::hasColumn('users', 'job_title_id')) {
                $table->foreignId('job_title_id')->nullable()->constrained()->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'job_title_id')) {
                $table->dropForeign(['job_title_id']);
                $table->dropColumn('job_title_id');
            }
            // We won't drop department_id here since it might have come from another migration
        });
        Schema::dropIfExists('job_titles');
    }
};
