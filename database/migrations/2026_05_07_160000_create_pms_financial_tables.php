<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Folios
        Schema::create('folios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            $table->foreignId('booking_id')->unique()->constrained()->onDelete('cascade');
            $table->enum('status', ['open', 'closed', 'settled'])->default('open');
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('settled_at')->nullable();
            $table->decimal('balance', 12, 2)->default(0.00);
            $table->timestamps();

            $table->index(['hotel_id', 'status']);
        });

        // 2. Folio Charges
        Schema::create('folio_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('folio_id')->constrained()->onDelete('cascade');
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->string('type'); // room_rate, upsell, fnb, laundry, manual
            $table->string('description');
            $table->decimal('amount', 12, 2);
            $table->timestamp('posted_at')->nullable();
            $table->foreignId('posted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('is_voided')->default(false);
            $table->timestamps();

            $table->index(['folio_id', 'type']);
            $table->index(['hotel_id', 'posted_at']);
        });

        // 3. Night Audit Logs
        Schema::create('night_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->date('audit_date');
            $table->enum('status', ['pending', 'running', 'completed', 'failed'])->default('pending');
            $table->foreignId('run_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->json('summary_json')->nullable();
            $table->timestamps();

            $table->unique(['hotel_id', 'audit_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('night_audit_logs');
        Schema::dropIfExists('folio_charges');
        Schema::dropIfExists('folios');
    }
};
