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
        Schema::create('platform_broadcasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The Super Admin creator
            $table->string('title');
            $table->text('message'); // Supports HTML for rich content
            $table->string('type')->default('info'); // info, warning, danger, success
            $table->boolean('is_active')->default(true);
            $table->boolean('is_dismissible')->default(true);
            $table->string('link_url')->nullable();
            $table->string('link_label')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_broadcasts');
    }
};
