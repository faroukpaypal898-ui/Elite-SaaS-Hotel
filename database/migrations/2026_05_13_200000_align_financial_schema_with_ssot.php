<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * BIGINT Financial Schema Alignment
 * 
 * This migration aligns all monetary columns with the SSOT (Single Source of Truth)
 * where all amounts are stored as BIGINT in minor units (cents).
 * 
 * It is idempotent and database-agnostic (MySQL/SQLite).
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. BOOKINGS
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'total_amount')) {
                // Pre-migration cleanup for data already in decimal
                DB::statement("UPDATE bookings SET total_amount = ROUND(total_amount * 100) WHERE total_amount < 100000 AND total_amount > 0");
                $table->bigInteger('total_amount')->default(0)->change();
            }
        });

        // 2. EXPENSES
        Schema::table('expenses', function (Blueprint $table) {
            if (Schema::hasColumn('expenses', 'amount')) {
                DB::statement("UPDATE expenses SET amount = ROUND(amount * 100) WHERE amount < 100000 AND amount > 0");
                $table->bigInteger('amount')->default(0)->change();
            }
        });

        // 3. FOLIOS
        if (Schema::hasTable('folios')) {
            Schema::table('folios', function (Blueprint $table) {
                if (!Schema::hasColumn('folios', 'total_charges')) {
                    $table->bigInteger('total_charges')->default(0);
                    $table->bigInteger('total_payments')->default(0);
                }
                if (Schema::hasColumn('folios', 'balance')) {
                    DB::statement("UPDATE folios SET balance = ROUND(balance * 100) WHERE balance < 100000 AND balance > 0");
                    $table->bigInteger('balance')->default(0)->change();
                }
            });
        }

        // 4. FOLIO_CHARGES
        if (Schema::hasTable('folio_charges')) {
            Schema::table('folio_charges', function (Blueprint $table) {
                if (Schema::hasColumn('folio_charges', 'amount') && !Schema::hasColumn('folio_charges', 'unit_amount')) {
                    $table->renameColumn('amount', 'unit_amount');
                }
            });

            Schema::table('folio_charges', function (Blueprint $table) {
                if (!Schema::hasColumn('folio_charges', 'total_amount')) {
                    $table->bigInteger('total_amount')->default(0);
                    $table->decimal('quantity', 10, 2)->default(1.00);
                    $table->date('date')->nullable();
                }
                
                if (!Schema::hasColumn('folio_charges', 'reference_id')) {
                    $table->unsignedBigInteger('reference_id')->nullable();
                    $table->string('reference_type')->nullable();
                }

                if (!Schema::hasColumn('folio_charges', 'voided_at')) {
                    $table->timestamp('voided_at')->nullable();
                }

                DB::statement("UPDATE folio_charges SET unit_amount = ROUND(unit_amount * 100) WHERE unit_amount < 100000 AND unit_amount > 0");
                $table->bigInteger('unit_amount')->default(0)->change();
                $table->bigInteger('total_amount')->default(0)->change();
            });
            DB::statement("UPDATE folio_charges SET total_amount = unit_amount * quantity WHERE total_amount = 0");
        }

        // 5. FOLIO_PAYMENTS
        if (Schema::hasTable('folio_payments')) {
            Schema::table('folio_payments', function (Blueprint $table) {
                DB::statement("UPDATE folio_payments SET amount = ROUND(amount * 100) WHERE amount < 100000 AND amount > 0");
                $table->bigInteger('amount')->default(0)->change();
            });
        }

        // 6. JOURNAL_ENTRIES
        Schema::table('journal_entries', function (Blueprint $table) {
            if (!Schema::hasColumn('journal_entries', 'entry_number')) {
                $table->string('entry_number')->nullable()->unique();
                $table->string('type')->default('standard');
                $table->string('status')->default('draft');
            }
        });

        // 7. LEDGER_ENTRIES
        if (Schema::hasTable('ledger_entries')) {
            Schema::table('ledger_entries', function (Blueprint $table) {
                if (!Schema::hasColumn('ledger_entries', 'debit_amount')) {
                    $table->bigInteger('debit_amount')->default(0);
                    $table->bigInteger('credit_amount')->default(0);
                }
            });

            if (Schema::hasColumn('ledger_entries', 'direction')) {
                DB::statement("UPDATE ledger_entries SET debit_amount = ROUND(amount * 100) WHERE direction = 'debit' AND debit_amount = 0");
                DB::statement("UPDATE ledger_entries SET credit_amount = ROUND(amount * 100) WHERE direction = 'credit' AND credit_amount = 0");
            }
        }

        // 8. MENU_ITEMS
        if (Schema::hasTable('menu_items')) {
            Schema::table('menu_items', function (Blueprint $table) {
                DB::statement("UPDATE menu_items SET price = ROUND(price * 100) WHERE price < 100000 AND price > 0");
                $table->bigInteger('price')->default(0)->change();
            });
        }

        // 9. RESTAURANT_ORDERS
        if (Schema::hasTable('restaurant_order_items')) {
            Schema::table('restaurant_order_items', function (Blueprint $table) {
                if (Schema::hasColumn('restaurant_order_items', 'price') && !Schema::hasColumn('restaurant_order_items', 'unit_price')) {
                    $table->renameColumn('price', 'unit_price');
                }
            });
            Schema::table('restaurant_order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('restaurant_order_items', 'total_price')) {
                    $table->bigInteger('total_price')->default(0);
                }
                DB::statement("UPDATE restaurant_order_items SET unit_price = ROUND(unit_price * 100) WHERE unit_price < 100000 AND unit_price > 0");
                $table->bigInteger('unit_price')->default(0)->change();
                $table->bigInteger('total_price')->default(0)->change();
            });
            DB::statement("UPDATE restaurant_order_items SET total_price = unit_price * quantity WHERE total_price = 0");
        }

        // 10. PURCHASE_ORDERS
        if (Schema::hasTable('purchase_orders')) {
            Schema::table('purchase_orders', function (Blueprint $table) {
                DB::statement("UPDATE purchase_orders SET total_amount = ROUND(total_amount * 100) WHERE total_amount < 100000 AND total_amount > 0");
                $table->bigInteger('total_amount')->default(0)->change();
            });
        }

        // 11. PAYROLL
        if (Schema::hasTable('payroll_records')) {
            Schema::table('payroll_records', function (Blueprint $table) {
                DB::statement("UPDATE payroll_records SET base_salary = ROUND(base_salary * 100), net_salary = ROUND(net_salary * 100) WHERE net_salary < 1000000 AND net_salary > 0");
                $table->bigInteger('base_salary')->default(0)->change();
                $table->bigInteger('net_salary')->default(0)->change();
                
                if (!Schema::hasColumn('payroll_records', 'journal_entry_id')) {
                    $table->unsignedBigInteger('journal_entry_id')->nullable();
                }
            });
        }

        // 12. SERVICE_REQUESTS
        if (Schema::hasTable('service_requests')) {
            Schema::table('service_requests', function (Blueprint $table) {
                DB::statement("UPDATE service_requests SET actual_cost = ROUND(actual_cost * 100) WHERE actual_cost < 100000 AND actual_cost > 0");
                $table->bigInteger('actual_cost')->default(0)->change();
            });
        }
        
        // 13. NIGHT_AUDIT_LOGS
        if (Schema::hasTable('night_audit_logs')) {
            Schema::table('night_audit_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('night_audit_logs', 'total_revenue')) {
                    $table->bigInteger('total_revenue')->default(0);
                    $table->integer('rooms_charged')->default(0);
                    $table->unsignedBigInteger('journal_entry_id')->nullable();
                }
            });
        }
    }

    public function down(): void {}
};
