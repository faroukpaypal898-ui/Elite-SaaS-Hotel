<?php

namespace App\Jobs\Sync;

use App\Models\ChannelConnection;
use App\Services\OTA\ChannelManagerService;
use App\Services\Integrations\WebhookDispatcherService;
use App\Jobs\ProcessBookingComWebhook;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PullOTABookings implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $hotelId) {
        $this->onQueue('webhooks');
    }

    public function handle(ChannelManagerService $channelManager, WebhookDispatcherService $dispatcher): void
    {
        $connections = ChannelConnection::where('hotel_id', $this->hotelId)
            ->where('status', 'active')
            ->get();

        foreach ($connections as $connection) {
            $since = $connection->last_sync_at?->toDateTime();
            $bookings = $channelManager->fetchBookings($connection, $since);

            Log::info("PullOTABookings: Fetched " . count($bookings) . " bookings from {$connection->channel}.");

            foreach ($bookings as $booking) {
                // Route through existing webhook dispatcher for idempotency + observability
                $referenceId = $booking['reservation_id'] ?? ($booking['id'] ?? uniqid());

                $dispatcher->dispatch(
                    $connection->channel,
                    'reservation.created',
                    $booking,
                    (string) $referenceId,
                    $this->hotelId,
                    ProcessBookingComWebhook::class // Reuse existing handler
                );
            }
        }
    }
}
