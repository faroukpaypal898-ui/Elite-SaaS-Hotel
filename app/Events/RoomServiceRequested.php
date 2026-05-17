<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RoomServiceRequested implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $hotelId;
    public $requestDetails;

    public function __construct($hotelId, $requestDetails)
    {
        $this->hotelId = $hotelId;
        $this->requestDetails = $requestDetails;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('hotel.' . $this->hotelId . '.requests'),
        ];
    }
}
