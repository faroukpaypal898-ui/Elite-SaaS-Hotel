<?php

namespace App\Listeners;

use App\Events\RoomStatusChanged;
use App\Models\Enums\RoomStatus;
use App\Models\ServiceRequest;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class AutomateOperationalWorkflows
{
    /**
     * Handle the event.
     */
    public function handle(RoomStatusChanged $event): void
    {
        $room = $event->room;
        $target = $event->newStatus;

        // 1. Housekeeping Automation
        if ($target === RoomStatus::VACANT_DIRTY || $target === RoomStatus::OCCUPIED_DIRTY) {
            $this->createCleaningTask($room, $target);
        }

        // 2. Audit Logging
        Log::channel('pms')->info('Operational Workflow Automation Triggered', [
            'room' => $room->name,
            'target_state' => $target->value,
            'reason' => $event->reason
        ]);
    }

    protected function createCleaningTask($room, RoomStatus $status)
    {
        // Check if there's already an active cleaning task for this room
        $exists = ServiceRequest::where('room_id', $room->id)
            ->where('type', 'cleaning')
            ->whereIn('status', ['pending', 'in_progress'])
            ->exists();

        if (!$exists) {
            ServiceRequest::create([
                'hotel_id' => $room->hotel_id,
                'branch_id' => $room->branch_id,
                'room_id' => $room->id,
                'type' => 'cleaning',
                'title' => "Room Cleaning Required ({$status->label()})",
                'description' => "Automated task created via Room Status Change to {$status->value}.",
                'priority' => $status === RoomStatus::VACANT_DIRTY ? 'high' : 'normal',
                'status' => 'pending'
            ]);

            Log::info("Housekeeping task auto-created for Room {$room->name}");
        }
    }
}
