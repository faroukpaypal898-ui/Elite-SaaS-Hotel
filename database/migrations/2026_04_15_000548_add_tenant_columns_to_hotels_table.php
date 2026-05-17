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
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('subdomain')->nullable()->unique()->after('slug');
            $table->string('theme_name')->nullable()->default('luxury')->after('subdomain');
            $table->string('subscription_plan')->nullable()->after('theme_name');
            $table->string('subscription_status')->default('active')->after('subscription_plan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['subdomain', 'theme_name', 'subscription_plan', 'subscription_status']);
        });
    }
};
