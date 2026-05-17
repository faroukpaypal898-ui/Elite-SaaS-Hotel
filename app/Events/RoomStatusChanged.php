<?php

namespace App\Events;

use App\Models\Enums\RoomStatus;
use App\Models\Room;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RoomStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Room $room,
        public RoomStatus $oldStatus,
        public RoomStatus $newStatus,
        public ?string $reason = null
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('hotel.' . $this->room->hotel_id),
            new PrivateChannel('branch.' . $this->room->branch_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'room.status.updated';
    }
}
