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

class PushRatesToOTA implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120];

    public function __construct(
        public Room   $room,
        public float  $price,
        public Carbon $from,
        public Carbon $to
    ) {
        $this->onQueue('webhooks');
    }

    public function handle(ChannelManagerService $channelManager): void
    {
        $connections = ChannelConnection::where('hotel_id', $this->room->hotel_id)
            ->where('status', 'active')
            ->get();

        foreach ($connections as $connection) {
            $channelManager->pushRate($connection, $this->room, $this->price, $this->from, $this->to);
        }
    }
}
