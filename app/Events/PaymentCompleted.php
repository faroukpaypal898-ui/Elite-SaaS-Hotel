<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentCompleted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $hotelId;
    public $paymentDetails;

    public function __construct($hotelId, $paymentDetails)
    {
        $this->hotelId = $hotelId;
        $this->paymentDetails = $paymentDetails;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('hotel.' . $this->hotelId . '.payments'),
        ];
    }
}
