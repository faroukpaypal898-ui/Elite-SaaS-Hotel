<?php

namespace App\Jobs\Sync;

use App\Models\Hotel;
use App\Models\Booking;
use App\Models\ChannelConnection;
use App\Events\OverbookingDetected;
use App\Services\OTA\ChannelManagerService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NightReconciliationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        $this->onQueue('webhooks');
    }

    public function handle(ChannelManagerService $channelManager): void
    {
        $hotels = Hotel::where('is_active', true)->get();

        foreach ($hotels as $hotel) {
            $this->reconcileHotel($hotel, $channelManager);
        }
    }

    protected function reconcileHotel(Hotel $hotel, ChannelManagerService $channelManager): void
    {
        $connections = ChannelConnection::where('hotel_id', $hotel->id)
            ->where('status', 'active')
            ->get();

        foreach ($connections as $connection) {
            // Fetch last 7 days of bookings from OTA
            $since = now()->subDays(7)->toDateTime();
            $otaBookings = $channelManager->fetchBookings($connection, $since);
            $otaIds = collect($otaBookings)->pluck('reservation_id')->filter()->toArray();

            if (empty($otaIds)) continue;

            // Compare against local DB — check for mismatches
            $localOTABookings = Booking::where('hotel_id', $hotel->id)
                ->whereIn('source_reference', $otaIds)
                ->pluck('source_reference')
                ->toArray();

            $missing = array_diff($otaIds, $localOTABookings);

            if (!empty($missing)) {
                Log::critical("RECONCILIATION: {$connection->channel} has " . count($missing) . " bookings missing locally for Hotel #{$hotel->id}!");

                event(new OverbookingDetected($hotel->id, $connection->channel, $missing));
            } else {
                Log::info("RECONCILIATION: Hotel #{$hotel->id} — {$connection->channel} is in sync ✅");
            }
        }
    }
}
