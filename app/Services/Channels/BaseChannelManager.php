<?php

namespace App\Services\Channels;

use App\Models\Booking;
use App\Models\RoomVariant;
use App\Models\RoomMapping;

abstract class BaseChannelManager
{
    /**
     * Update room availability on the external channel.
     */
    abstract public function updateAvailability(RoomMapping $mapping, int $quantity): bool;

    /**
     * Update room prices on the external channel.
     */
    abstract public function updatePrice(RoomMapping $mapping, float $price): bool;

    /**
     * Fetch new reservations from the channel.
     */
    abstract public function fetchReservations(): array;

    /**
     * Process an external reservation into a local booking.
     */
    public function ingestReservation(array $externalData)
    {
        // To be implemented with common logic (locking, etc.)
    }
}
