<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Chart of Accounts
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code'); // e.g., 1001 for Cash
            $table->enum('type', ['asset', 'liability', 'equity', 'income', 'expense']);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['hotel_id', 'code']);
        });

        // 2. Journal Entries (Groups transaction legs)
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->string('description');
            $table->string('reference_type')->nullable(); // e.g., 'Booking', 'Expense'
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        // 3. Ledger Entries (Debit/Credit legs)
        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_entry_id')->constrained()->onDelete('cascade');
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->bigInteger('amount'); // In cents/piasters (integer)
            $table->enum('direction', ['debit', 'credit']);
            $table->timestamps();
        });

        // 4. Expenses (Standardized)
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->string('category'); 
            $table->decimal('amount', 15, 2);
            $table->string('currency_code', 3)->default('USD');
            $table->date('expense_date');
            $table->string('receipt_path')->nullable();
            $table->foreignId('account_id')->nullable()->constrained('accounts');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('accounts');
    }
};
