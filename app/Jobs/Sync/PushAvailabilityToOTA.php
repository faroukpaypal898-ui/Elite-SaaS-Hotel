<?php

namespace App\Jobs\Sync;

use App\Models\ChannelConnection;
use App\Models\Room;
use App\Services\OTA\ChannelManagerService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PushAvailabilityToOTA implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120]; // seconds between retries

    public function __construct(
        public Room   $room,
        public Carbon $from,
        public Carbon $to,
        public int    $quantity
    ) {
        $this->onQueue('webhooks');
    }

    public function handle(ChannelManagerService $channelManager): void
    {
        // Get all active channel connections for this hotel
        $connections = ChannelConnection::where('hotel_id', $this->room->hotel_id)
            ->where('status', 'active')
            ->get();

        foreach ($connections as $connection) {
            $result = $channelManager->pushAvailability(
                $connection,
                $this->room,
                $this->from,
                $this->to,
                $this->quantity
            );

            Log::info("Availability push to {$connection->channel}: " . ($result ? 'SUCCESS' : 'FAILED'));
        }
    }
}
