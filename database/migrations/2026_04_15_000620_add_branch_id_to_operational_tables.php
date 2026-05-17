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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
        });
        Schema::table('rooms', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->constrained('branches')->cascadeOnDelete();
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
        });
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->constrained('branches')->cascadeOnDelete();
        });
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->constrained('branches')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('branch_id');
        });
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('branch_id');
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('branch_id');
        });
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropColumn('branch_id');
        });
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('branch_id');
        });
    }
};
