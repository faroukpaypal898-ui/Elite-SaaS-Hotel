<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GuestCheckedIn implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $hotelId;
    public $guestDetails;

    public function __construct($hotelId, $guestDetails)
    {
        $this->hotelId = $hotelId;
        $this->guestDetails = $guestDetails;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('hotel.' . $this->hotelId . '.checkins'),
        ];
    }
}
