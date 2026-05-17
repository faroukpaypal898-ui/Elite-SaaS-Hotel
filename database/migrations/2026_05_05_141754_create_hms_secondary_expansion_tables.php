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
        // 1. Laundry Orders
        Schema::create('laundry_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('guest_name')->nullable();
            $table->string('room_number')->nullable();
            $table->json('items'); // e.g., {"shirt": 2, "pants": 1}
            $table->enum('service_type', ['wash_fold', 'wash_iron', 'dry_clean'])->default('wash_fold');
            $table->enum('status', ['received', 'processing', 'ready', 'delivered', 'cancelled'])->default('received');
            $table->decimal('total_price', 10, 2)->default(0.00);
            $table->dateTime('delivery_expected_at')->nullable();
            $table->timestamps();
        });

        // 2. Purchase Orders (Advanced)
        Schema::create('purchase_orders_v2', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
            $table->string('po_number');
            $table->json('items');
            $table->decimal('total_amount', 12, 2);
            $table->enum('status', ['draft', 'pending_approval', 'approved', 'ordered', 'received', 'cancelled'])->default('draft');
            $table->foreignId('requested_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        // 3. Quality Audits
        Schema::create('quality_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('audit_type'); 
            $table->foreignId('auditor_id')->constrained('users');
            $table->json('checklist_results'); 
            $table->integer('score')->default(0); 
            $table->text('comments')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quality_audits');
        Schema::dropIfExists('purchase_orders_v2');
        Schema::dropIfExists('laundry_orders');
    }
};
