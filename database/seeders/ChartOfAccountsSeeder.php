<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

/**
 * Seeds the Standard Hotel Chart of Accounts per projectArchitecture.md §7.3.
 *
 * Called when a new hotel tenant is provisioned.
 * System accounts (is_system = true) cannot be deleted by hotel admins.
 */
class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        // Get all hotels that don't have accounts yet
        $hotelIds = \App\Models\Hotel::pluck('id');

        foreach ($hotelIds as $hotelId) {
            // Skip if already seeded
            if (Account::withoutGlobalScopes()->where('hotel_id', $hotelId)->exists()) {
                continue;
            }

            $this->seedForHotel($hotelId);
        }
    }

    /**
     * Seed the full CoA for a specific hotel.
     */
    public function seedForHotel(int $hotelId): void
    {
        $accounts = [
            // ── 1000-1999: Assets ──────────────────────────────
            ['code' => '1010', 'name' => 'Cash (USD)',                     'type' => 'asset',     'subtype' => 'current_asset'],
            ['code' => '1020', 'name' => 'Bank Account (Checking)',        'type' => 'asset',     'subtype' => 'current_asset'],
            ['code' => '1030', 'name' => 'Accounts Receivable - Guests',   'type' => 'asset',     'subtype' => 'current_asset'],
            ['code' => '1040', 'name' => 'Accounts Receivable - Corporate','type' => 'asset',     'subtype' => 'current_asset'],
            ['code' => '1050', 'name' => 'Deferred Revenue (Advance Deposits)', 'type' => 'asset','subtype' => 'current_asset'],
            ['code' => '1100', 'name' => 'Inventory - Minibar',            'type' => 'asset',     'subtype' => 'current_asset'],
            ['code' => '1110', 'name' => 'Inventory - F&B',               'type' => 'asset',     'subtype' => 'current_asset'],
            ['code' => '1200', 'name' => 'Linen & Operating Supplies',     'type' => 'asset',     'subtype' => 'current_asset'],
            ['code' => '1500', 'name' => 'Property & Equipment',           'type' => 'asset',     'subtype' => 'fixed_asset'],

            // ── 2000-2999: Liabilities ─────────────────────────
            ['code' => '2010', 'name' => 'Accounts Payable - Suppliers',   'type' => 'liability', 'subtype' => 'current_liability'],
            ['code' => '2020', 'name' => 'Salaries Payable',              'type' => 'liability', 'subtype' => 'current_liability'],
            ['code' => '2030', 'name' => 'Tax Payable (VAT/GST)',          'type' => 'liability', 'subtype' => 'current_liability'],
            ['code' => '2040', 'name' => 'Security Deposits Held',         'type' => 'liability', 'subtype' => 'current_liability'],
            ['code' => '2050', 'name' => 'Deferred Revenue - Gift Cards',  'type' => 'liability', 'subtype' => 'current_liability'],

            // ── 3000-3999: Equity ──────────────────────────────
            ['code' => '3010', 'name' => 'Retained Earnings',             'type' => 'equity',    'subtype' => null],
            ['code' => '3020', 'name' => "Owner's Capital",               'type' => 'equity',    'subtype' => null],

            // ── 4000-4999: Revenue ─────────────────────────────
            ['code' => '4010', 'name' => 'Room Revenue',                   'type' => 'income',    'subtype' => 'operating_revenue'],
            ['code' => '4020', 'name' => 'F&B Revenue',                    'type' => 'income',    'subtype' => 'operating_revenue'],
            ['code' => '4030', 'name' => 'Spa Revenue',                    'type' => 'income',    'subtype' => 'operating_revenue'],
            ['code' => '4040', 'name' => 'Laundry Revenue',                'type' => 'income',    'subtype' => 'operating_revenue'],
            ['code' => '4050', 'name' => 'Cancellation Fees',              'type' => 'income',    'subtype' => 'other_revenue'],
            ['code' => '4060', 'name' => 'No-Show Fees',                   'type' => 'income',    'subtype' => 'other_revenue'],
            ['code' => '4070', 'name' => 'Early Departure Fees',           'type' => 'income',    'subtype' => 'other_revenue'],

            // ── 5000-5999: Expenses ────────────────────────────
            ['code' => '5010', 'name' => 'Salaries & Wages',              'type' => 'expense',   'subtype' => 'operating_expense'],
            ['code' => '5020', 'name' => 'F&B Cost of Sales',             'type' => 'expense',   'subtype' => 'cost_of_sales'],
            ['code' => '5030', 'name' => 'Linen & Laundry',               'type' => 'expense',   'subtype' => 'operating_expense'],
            ['code' => '5040', 'name' => 'Maintenance & Repairs',          'type' => 'expense',   'subtype' => 'operating_expense'],
            ['code' => '5050', 'name' => 'Utilities',                      'type' => 'expense',   'subtype' => 'operating_expense'],
            ['code' => '5060', 'name' => 'Marketing & Distribution',       'type' => 'expense',   'subtype' => 'operating_expense'],
            ['code' => '5070', 'name' => 'SaaS Platform Fee',             'type' => 'expense',   'subtype' => 'operating_expense'],
        ];

        foreach ($accounts as $account) {
            Account::withoutGlobalScopes()->create([
                'hotel_id'  => $hotelId,
                'code'      => $account['code'],
                'name'      => $account['name'],
                'type'      => $account['type'],
                'subtype'   => $account['subtype'],
                'currency'  => 'USD',
                'is_system' => true,
                'is_active' => true,
            ]);
        }
    }
}
