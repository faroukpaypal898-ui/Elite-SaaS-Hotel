<?php

namespace App\Listeners;

use App\Events\Booking\BookingCreated;
use App\Models\ChannelConnection;
use App\Services\OTA\ChannelManagerService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SyncWithChannelManager implements ShouldQueue
{
    use InteractsWithQueue;

    public string $queue = 'ota-sync';
    public int $tries = 3;
    public int $backoff = 60; // seconds between retries

    public function __construct()
    {
        //
    }

    public function handle(BookingCreated $event): void
    {
        $booking = $event->booking;

        /** @var ChannelConnection[] $connections */
        $connections = ChannelConnection::where('hotel_id', $booking->hotel_id)
            ->where('is_active', true)
            ->get();

        if ($connections->isEmpty()) {
            return;
        }

        $service = app(ChannelManagerService::class);
        $room    = $booking->roomVariant?->room;

        if (!$room) {
            Log::warning("SyncWithChannelManager: No room found for booking #{$booking->id}");
            return;
        }

        $from = Carbon::parse($booking->check_in);
        $to   = Carbon::parse($booking->check_out);

        foreach ($connections as $connection) {
            $result = $service->pushAvailability($connection, $room, $from, $to, 0); // 0 = sold out for this variant
            Log::info("OTA availability pushed to {$connection->channel} for Hotel #{$booking->hotel_id}: " . ($result ? 'OK' : 'FAILED'));
        }
    }
}
