<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * PermissionSeeder — Atomic permissions for Enterprise PMS.
 *
 * Coexists with existing coarse permissions (manage housekeeping, view bookings etc).
 * These atomic permissions enable per-action authorization in controllers via
 * $this->authorize('reservations.cancel') without touching middleware logic.
 *
 * Run: php artisan db:seed --class=PermissionSeeder
 * Safe to re-run: uses firstOrCreate throughout.
 */
class PermissionSeeder extends Seeder
{
    /**
     * Atomic permissions grouped by domain.
     * Format: 'domain.action'
     */
    private const PERMISSIONS = [
        // ── Reservations ────────────────────────────────────────────────
        'reservations.view',
        'reservations.create',
        'reservations.edit',
        'reservations.cancel',
        'reservations.check_in',
        'reservations.check_out',

        // ── Rooms ────────────────────────────────────────────────────────
        'rooms.view',
        'rooms.create',
        'rooms.edit',
        'rooms.override_status',
        'rooms.block',

        // ── Payments ─────────────────────────────────────────────────────
        'payments.view',
        'payments.process',
        'payments.refund',

        // ── Housekeeping ─────────────────────────────────────────────────
        'housekeeping.view',
        'housekeeping.assign',
        'housekeeping.update_status',

        // ── Maintenance ──────────────────────────────────────────────────
        'maintenance.view',
        'maintenance.create',
        'maintenance.close',

        // ── Reports ──────────────────────────────────────────────────────
        'reports.view',
        'reports.export',

        // ── Users ────────────────────────────────────────────────────────
        'users.view',
        'users.invite',
        'users.deactivate',

        // ── Finance ──────────────────────────────────────────────────────
        'finance.view',
        'finance.post_charge',
        'finance.void_charge',
        'finance.run_night_audit',

        // ── HR ───────────────────────────────────────────────────────────
        'hr.view',
        'hr.manage_payroll',
        'hr.manage_attendance',

        // ── Analytics ────────────────────────────────────────────────────
        'analytics.view',
        'analytics.export',
    ];

    /**
     * Role → permissions matrix.
     * Only lists non-obvious grants. Hotel Admin gets everything via wildcard below.
     */
    private const ROLE_PERMISSIONS = [
        // "Receptionist" in plan = "Front Desk Staff" in DB
        'Front Desk Staff' => [
            'reservations.view', 'reservations.create', 'reservations.edit',
            'reservations.check_in', 'reservations.check_out',
            'rooms.view',
            'payments.view', 'payments.process',
            'housekeeping.view',
            'reports.view',
            'users.view',
            'finance.view', 'finance.post_charge',
        ],
        'Accountant' => [
            'reservations.view',
            'payments.view', 'payments.process', 'payments.refund',
            'finance.view', 'finance.post_charge', 'finance.void_charge', 'finance.run_night_audit',
            'reports.view', 'reports.export',
            'analytics.view', 'analytics.export',
        ],
        'Finance Manager' => [
            'reservations.view',
            'payments.view', 'payments.process', 'payments.refund',
            'finance.view', 'finance.post_charge', 'finance.void_charge', 'finance.run_night_audit',
            'reports.view', 'reports.export',
            'analytics.view', 'analytics.export',
        ],
        'Housekeeper' => [
            'housekeeping.view', 'housekeeping.update_status',
            'rooms.view',
        ],
        // "Maintenance" in plan = "Maintenance Technician" in DB
        'Maintenance Technician' => [
            'maintenance.view', 'maintenance.create', 'maintenance.close',
            'rooms.view',
        ],
        // "Branch Manager" in plan = "Department Manager" in DB
        'Department Manager' => [
            'reservations.view', 'reservations.create', 'reservations.edit',
            'reservations.cancel', 'reservations.check_in', 'reservations.check_out',
            'rooms.view', 'rooms.create', 'rooms.edit', 'rooms.override_status', 'rooms.block',
            'payments.view', 'payments.process', 'payments.refund',
            'housekeeping.view', 'housekeeping.assign', 'housekeeping.update_status',
            'maintenance.view', 'maintenance.create', 'maintenance.close',
            'reports.view', 'reports.export',
            'users.view', 'users.invite',
            'finance.view', 'finance.post_charge', 'finance.void_charge',
            'hr.view', 'hr.manage_attendance',
            'analytics.view',
        ],
        'Revenue Manager' => [
            'reservations.view',
            'rooms.view', 'rooms.override_status',
            'payments.view',
            'finance.view', 'finance.run_night_audit',
            'reports.view', 'reports.export',
            'analytics.view', 'analytics.export',
        ],
        'HR Manager' => [
            'hr.view', 'hr.manage_payroll', 'hr.manage_attendance',
            'users.view', 'users.invite', 'users.deactivate',
            'reports.view',
        ],
        'Concierge' => [
            'reservations.view',
            'housekeeping.view',
            'rooms.view',
            'users.view',
        ],
        'Security Officer' => [
            'rooms.view',
            'users.view',
            'reports.view',
        ],
        'Spa Manager' => [
            'reservations.view',
            'finance.view',
            'reports.view',
            'analytics.view',
        ],
        // Hotel Admin and Super Admin: get ALL permissions (handled below)
    ];

    public function run(): void
    {
        // Step 1: Create all atomic permissions
        foreach (self::PERMISSIONS as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $this->command->info('✅ Created ' . count(self::PERMISSIONS) . ' atomic permissions.');

        // Step 2: Assign permissions to roles
        foreach (self::ROLE_PERMISSIONS as $roleName => $permissions) {
            $role = Role::where('name', $roleName)->where('guard_name', 'web')->first();

            if (! $role) {
                $this->command->warn("⚠️  Role '{$roleName}' not found — skipping.");
                continue;
            }

            // givePermissionTo is idempotent (won't duplicate)
            $role->givePermissionTo($permissions);
            $this->command->info("✅  {$roleName}: " . count($permissions) . ' permissions assigned.');
        }

        // Step 3: Hotel Admin and Super Admin get all permissions
        foreach (['Hotel Admin', 'Super Admin'] as $roleName) {
            $role = Role::where('name', $roleName)->where('guard_name', 'web')->first();
            if ($role) {
                $role->givePermissionTo(self::PERMISSIONS);
                $this->command->info("✅  {$roleName}: all permissions granted.");
            }
        }
    }
}
