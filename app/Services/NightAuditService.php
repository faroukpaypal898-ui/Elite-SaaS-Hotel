<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\Booking;
use App\Models\NightAuditLog;
use App\Models\DailyMetric;
use App\Services\FolioService;
use App\Services\AccountingService;
use App\Services\Analytics\KpiService;
use App\DTOs\FolioChargeDTO;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * NightAuditService — Handles the daily closure of the PMS business day.
 */
class NightAuditService
{
    public function __construct(
        protected FolioService $folioService,
        protected AccountingService $accountingService,
        protected KpiService $kpiService
    ) {}

    /**
     * Run the night audit for a specific hotel and date.
     */
    public function run(Hotel $hotel, string $date): array
    {
        return DB::transaction(function () use ($hotel, $date) {
            $auditDate = Carbon::parse($date);
            
            // 1. Initialize Audit Log
            $log = NightAuditLog::firstOrCreate(
                ['hotel_id' => $hotel->id, 'audit_date' => $auditDate->format('Y-m-d')],
                ['status' => 'running', 'started_at' => now(), 'run_by' => auth()->id()]
            );

            $summary = [
                'charges_posted' => 0,
                'revenue_posted' => 0,
                'bookings_processed' => 0,
            ];

            // 2. Post Nightly Room Charges
            // Process all guests who are currently checked in
            $inHouseBookings = Booking::where('hotel_id', $hotel->id)
                ->where('status', 'checked_in')
                ->whereDate('check_in', '<=', $auditDate)
                ->whereDate('check_out', '>', $auditDate)
                ->get();

            foreach ($inHouseBookings as $booking) {
                $nights = Carbon::parse($booking->check_in)->diffInDays($booking->check_out) ?: 1;
                // amounts are BIGINT cents now
                $dailyRate = (int) round($booking->total_amount / $nights);

                // Find or create folio
                $folio = $this->folioService->openForBooking($booking);

                // Post room charge using DTO
                $this->folioService->postCharge(new FolioChargeDTO(
                    folioId: $folio->id,
                    chargeType: 'room_rate',
                    unitAmount: $dailyRate,
                    description: "Room Charge - Night of " . $auditDate->format('M d, Y'),
                    date: $auditDate->format('Y-m-d')
                ));

                $summary['charges_posted']++;
                $summary['revenue_posted'] += $dailyRate;
                $summary['bookings_processed']++;
            }

            // 2.1 Post General Ledger Entry for Nightly Revenue
            if ($summary['revenue_posted'] > 0) {
                $journal = $this->accountingService->postNightlyRoomCharges(
                    (int) $hotel->id,
                    (int) auth()->user()->branch_id, // Assuming current user's branch for now or resolve from hotel
                    $auditDate->format('Y-m-d'),
                    (int) $summary['revenue_posted']
                );
                $log->journal_entry_id = $journal->id;
            }

            // 3. Calculate KPIs
            $summary['occupancy_rate'] = $this->kpiService->occupancyRate($hotel, $date);
            $summary['adr']            = $this->kpiService->adr($hotel, $date);
            $summary['revpar']         = $this->kpiService->revpar($hotel, $date);

            // 4. Update Daily Metrics
            DailyMetric::updateOrCreate(
                ['hotel_id' => $hotel->id, 'date' => $auditDate->format('Y-m-d')],
                [
                    'occupancy_rate' => $summary['occupancy_rate'],
                    'adr'            => $summary['adr'],
                    'revpar'         => $summary['revpar'],
                    'total_revenue'  => $summary['revenue_posted'],
                    // Other existing metrics can be preserved or updated here
                ]
            );

            // 5. Finalize Audit Log
            $log->update([
                'status' => 'completed',
                'completed_at' => now(),
                'rooms_charged' => $summary['charges_posted'],
                'total_revenue' => $summary['revenue_posted'],
                'summary_json' => $summary
            ]);

            Log::info("Night Audit completed for Hotel #{$hotel->id} on {$date}", $summary);

            return $summary;
        });
    }
}
