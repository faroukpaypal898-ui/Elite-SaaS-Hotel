<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OverbookingDetected
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int    $hotelId,
        public string $channel,
        public array  $missingReservationIds
    ) {}
}
