<?php

namespace App\Services\OTA\Contracts;

use App\Models\Room;
use Carbon\Carbon;

interface OTAAdapterInterface
{
    /**
     * Push availability (open/close dates) for a room to the OTA.
     */
    public function pushAvailability(Room $room, Carbon $from, Carbon $to, int $quantity): bool;

    /**
     * Push a nightly rate for a room to the OTA.
     */
    public function pushRate(Room $room, float $price, Carbon $from, Carbon $to): bool;

    /**
     * Pull new/modified bookings from the OTA since last sync.
     */
    public function fetchBookings(?\DateTime $since = null): array;

    /**
     * Return a unique identifier for this channel.
     */
    public function getChannelName(): string;
}
