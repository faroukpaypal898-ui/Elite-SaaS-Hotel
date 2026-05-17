<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add missing composite indexes to the HMS expansion tables (2026_05_05).
 *
 * Without these indexes, every admin dashboard query that filters by
 * hotel_id + branch_id or hotel_id + status performs a full table scan.
 * At 10k+ rows this becomes a bottleneck (100ms+ per query).
 *
 * Index strategy:
 *  - (hotel_id, branch_id) on all operational tables → multi-tenant primary filter
 *  - (hotel_id, status)    on workflow tables → most common dashboard filter
 *  - (hotel_id, <date>)    on time-series tables → date-range queries (reports)
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── maintenance_tickets ──────────────────────────────────────────
        Schema::table('maintenance_tickets', function (Blueprint $table) {
            $table->index(['hotel_id', 'branch_id'],  'mt_hotel_branch_idx');
            $table->index(['hotel_id', 'status'],      'mt_hotel_status_idx');
            $table->index(['hotel_id', 'priority'],    'mt_hotel_priority_idx');
        });

        // ── guest_requests ───────────────────────────────────────────────
        Schema::table('guest_requests', function (Blueprint $table) {
            $table->index(['hotel_id', 'branch_id'],  'gr_hotel_branch_idx');
            $table->index(['hotel_id', 'status'],      'gr_hotel_status_idx');
        });

        // ── security_incidents ───────────────────────────────────────────
        Schema::table('security_incidents', function (Blueprint $table) {
            $table->index(['hotel_id', 'branch_id'],    'si_hotel_branch_idx');
            $table->index(['hotel_id', 'incident_time'], 'si_hotel_time_idx');
            $table->index(['hotel_id', 'severity'],      'si_hotel_severity_idx');
        });

        // ── spa_appointments ─────────────────────────────────────────────
        Schema::table('spa_appointments', function (Blueprint $table) {
            $table->index(['hotel_id', 'branch_id'],       'sa_hotel_branch_idx');
            $table->index(['hotel_id', 'appointment_time'], 'sa_hotel_time_idx');
            $table->index(['hotel_id', 'status'],            'sa_hotel_status_idx');
        });

        // ── event_bookings ───────────────────────────────────────────────
        Schema::table('event_bookings', function (Blueprint $table) {
            $table->index(['hotel_id', 'branch_id'],  'eb_hotel_branch_idx');
            $table->index(['hotel_id', 'start_time'], 'eb_hotel_time_idx');
            $table->index(['hotel_id', 'status'],      'eb_hotel_status_idx');
        });

        // ── laundry_orders ───────────────────────────────────────────────
        Schema::table('laundry_orders', function (Blueprint $table) {
            $table->index(['hotel_id', 'branch_id'], 'lo_hotel_branch_idx');
            $table->index(['hotel_id', 'status'],     'lo_hotel_status_idx');
        });

        // ── purchase_orders_v2 ───────────────────────────────────────────
        Schema::table('purchase_orders_v2', function (Blueprint $table) {
            $table->index(['hotel_id', 'branch_id'], 'po2_hotel_branch_idx');
            $table->index(['hotel_id', 'status'],     'po2_hotel_status_idx');
        });

        // ── quality_audits ───────────────────────────────────────────────
        Schema::table('quality_audits', function (Blueprint $table) {
            $table->index(['hotel_id', 'branch_id'], 'qa_hotel_branch_idx');
        });

        // ── job_titles ───────────────────────────────────────────────────
        Schema::table('job_titles', function (Blueprint $table) {
            $table->index(['hotel_id', 'department_id'], 'jt_hotel_dept_idx');
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_tickets',  fn(Blueprint $t) => $t->dropIndex(['mt_hotel_branch_idx', 'mt_hotel_status_idx', 'mt_hotel_priority_idx']));
        Schema::table('guest_requests',       fn(Blueprint $t) => $t->dropIndex(['gr_hotel_branch_idx', 'gr_hotel_status_idx']));
        Schema::table('security_incidents',   fn(Blueprint $t) => $t->dropIndex(['si_hotel_branch_idx', 'si_hotel_time_idx', 'si_hotel_severity_idx']));
        Schema::table('spa_appointments',     fn(Blueprint $t) => $t->dropIndex(['sa_hotel_branch_idx', 'sa_hotel_time_idx', 'sa_hotel_status_idx']));
        Schema::table('event_bookings',       fn(Blueprint $t) => $t->dropIndex(['eb_hotel_branch_idx', 'eb_hotel_time_idx', 'eb_hotel_status_idx']));
        Schema::table('laundry_orders',       fn(Blueprint $t) => $t->dropIndex(['lo_hotel_branch_idx', 'lo_hotel_status_idx']));
        Schema::table('purchase_orders_v2',   fn(Blueprint $t) => $t->dropIndex(['po2_hotel_branch_idx', 'po2_hotel_status_idx']));
        Schema::table('quality_audits',       fn(Blueprint $t) => $t->dropIndex(['qa_hotel_branch_idx']));
        Schema::table('job_titles',           fn(Blueprint $t) => $t->dropIndex(['jt_hotel_dept_idx']));
    }
};
