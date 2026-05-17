<?php

namespace App\Services;

use App\Models\Enums\RoomStatus;
use App\Models\Room;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

/**
 * RoomStateService — Enforces legal PMS state transitions.
 *
 * All room status changes MUST go through this service (via Room::setPmsStatus())
 * to ensure the state machine invariants are maintained.
 *
 * @see App\Models\Enums\RoomStatus (transition map)
 * @see App\Models\Room
 */
class RoomStateService
{
    /**
     * Transition a room to a new PMS state.
     *
     * @throws InvalidArgumentException if the transition is illegal.
     */
    public function transition(Room $room, RoomStatus $target, ?string $reason = null): void
    {
        $current = $room->pms_status;

        if (! $current->canTransitionTo($target)) {
            throw new InvalidArgumentException(
                "Illegal room state transition: {$current->value} → {$target->value} " .
                "(Room #{$room->id}, allowed: " . implode(', ', array_map(
                    fn(RoomStatus $s) => $s->value,
                    $current->allowedTransitions()
                )) . ")"
            );
        }

        $room->update(['pms_status' => $target->value]);

        event(new \App\Events\RoomStatusChanged($room, $current, $target, $reason));

        Log::info('Room state transition', [
            'room_id'   => $room->id,
            'room_name' => $room->name,
            'from'      => $current->value,
            'to'        => $target->value,
            'reason'    => $reason,
        ]);
    }

    /**
     * Force a state transition bypassing the transition guard.
     * Use ONLY for admin overrides and data corrections.
     * The bypass is logged explicitly.
     */
    public function forceTransition(Room $room, RoomStatus $target, string $reason, int $actorId): void
    {
        $current = $room->pms_status instanceof RoomStatus ? $room->pms_status->value : 'unknown';

        $room->update(['pms_status' => $target->value]);

        $oldStatus = \App\Models\Enums\RoomStatus::tryFrom($current) ?? $target;
        event(new \App\Events\RoomStatusChanged($room, $oldStatus, $target, $reason));

        Log::warning('Room state FORCED transition (admin override)', [
            'room_id'  => $room->id,
            'from'     => $current,
            'to'       => $target->value,
            'reason'   => $reason,
            'actor_id' => $actorId,
        ]);
    }

    /**
     * Check if a transition is legal without executing it.
     */
    public function canTransition(Room $room, RoomStatus $target): bool
    {
        $current = $room->pms_status;

        return $current && $current->canTransitionTo($target);
    }

    /**
     * Get all allowed next states for a room.
     *
     * @return RoomStatus[]
     */
    public function allowedTransitions(Room $room): array
    {
        $current = $room->pms_status;

        return $current ? $current->allowedTransitions() : [];
    }
}
