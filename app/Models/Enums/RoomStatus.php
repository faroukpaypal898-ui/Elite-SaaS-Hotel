<?php

namespace App\Models\Enums;

/**
 * RoomStatus — Unified PMS room state machine.
 *
 * Replaces the dual (operational_status + cleaning_status) approach with a
 * single authoritative state that captures both occupancy and cleanliness.
 *
 * Legal Transitions:
 *   VACANT_CLEAN   → RESERVED, OCCUPIED_CLEAN (check-in), BLOCKED, MAINTENANCE, OUT_OF_ORDER
 *   VACANT_DIRTY   → VACANT_CLEAN, MAINTENANCE, OUT_OF_ORDER
 *   OCCUPIED_CLEAN → OCCUPIED_DIRTY, OUT_OF_ORDER
 *   OCCUPIED_DIRTY → VACANT_DIRTY (checkout), OUT_OF_ORDER
 *   INSPECTED      → VACANT_CLEAN, VACANT_DIRTY, OCCUPIED_CLEAN
 *   OUT_OF_ORDER   → MAINTENANCE
 *   MAINTENANCE    → VACANT_DIRTY
 *   BLOCKED        → VACANT_CLEAN, VACANT_DIRTY
 *   RESERVED       → OCCUPIED_CLEAN (check-in), VACANT_DIRTY (no-show cancel)
 *
 * @see App\Services\RoomStateService
 * @see App\Models\Room
 */
enum RoomStatus: string
{
    case VACANT_CLEAN   = 'VACANT_CLEAN';
    case VACANT_DIRTY   = 'VACANT_DIRTY';
    case OCCUPIED_CLEAN = 'OCCUPIED_CLEAN';
    case OCCUPIED_DIRTY = 'OCCUPIED_DIRTY';
    case INSPECTED      = 'INSPECTED';
    case OUT_OF_ORDER   = 'OUT_OF_ORDER';
    case MAINTENANCE    = 'MAINTENANCE';
    case BLOCKED        = 'BLOCKED';
    case RESERVED       = 'RESERVED';

    // ── Human-readable labels ─────────────────────────────────────────────

    public function label(): string
    {
        return match($this) {
            self::VACANT_CLEAN   => 'Vacant – Clean',
            self::VACANT_DIRTY   => 'Vacant – Dirty',
            self::OCCUPIED_CLEAN => 'Occupied – Clean',
            self::OCCUPIED_DIRTY => 'Occupied – Dirty',
            self::INSPECTED      => 'Inspected',
            self::OUT_OF_ORDER   => 'Out of Order',
            self::MAINTENANCE    => 'Maintenance',
            self::BLOCKED        => 'Blocked',
            self::RESERVED       => 'Reserved',
        };
    }

    // ── Badge colors (Tailwind) ───────────────────────────────────────────

    public function color(): string
    {
        return match($this) {
            self::VACANT_CLEAN   => 'emerald',
            self::VACANT_DIRTY   => 'amber',
            self::OCCUPIED_CLEAN => 'blue',
            self::OCCUPIED_DIRTY => 'orange',
            self::INSPECTED      => 'teal',
            self::OUT_OF_ORDER   => 'red',
            self::MAINTENANCE    => 'rose',
            self::BLOCKED        => 'slate',
            self::RESERVED       => 'violet',
        };
    }

    // ── Availability helpers ──────────────────────────────────────────────

    /** Room can be booked by a new guest. */
    public function isBookable(): bool
    {
        return in_array($this, [self::VACANT_CLEAN, self::INSPECTED]);
    }

    /** Room is currently occupied by a guest. */
    public function isOccupied(): bool
    {
        return in_array($this, [self::OCCUPIED_CLEAN, self::OCCUPIED_DIRTY]);
    }

    /** Room is unavailable for any operational reason. */
    public function isUnavailable(): bool
    {
        return in_array($this, [self::OUT_OF_ORDER, self::MAINTENANCE, self::BLOCKED]);
    }

    /** Room needs housekeeping attention. */
    public function needsCleaning(): bool
    {
        return in_array($this, [self::VACANT_DIRTY, self::OCCUPIED_DIRTY]);
    }

    // ── Legal transition map ──────────────────────────────────────────────

    /** @return RoomStatus[] */
    public function allowedTransitions(): array
    {
        return match($this) {
            self::VACANT_CLEAN   => [self::RESERVED, self::OCCUPIED_CLEAN, self::BLOCKED, self::MAINTENANCE, self::OUT_OF_ORDER],
            self::VACANT_DIRTY   => [self::VACANT_CLEAN, self::INSPECTED, self::MAINTENANCE, self::OUT_OF_ORDER],
            self::OCCUPIED_CLEAN => [self::OCCUPIED_DIRTY, self::OUT_OF_ORDER],
            self::OCCUPIED_DIRTY => [self::VACANT_DIRTY, self::OUT_OF_ORDER],
            self::INSPECTED      => [self::VACANT_CLEAN, self::VACANT_DIRTY, self::OCCUPIED_CLEAN],
            self::OUT_OF_ORDER   => [self::MAINTENANCE],
            self::MAINTENANCE    => [self::VACANT_DIRTY],
            self::BLOCKED        => [self::VACANT_CLEAN, self::VACANT_DIRTY],
            self::RESERVED       => [self::OCCUPIED_CLEAN, self::VACANT_DIRTY],
        };
    }

    public function canTransitionTo(RoomStatus $target): bool
    {
        return in_array($target, $this->allowedTransitions());
    }
}
