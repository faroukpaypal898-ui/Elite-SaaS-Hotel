<?php

declare(strict_types=1);

namespace App\Events\Booking;

use App\Events\TenantAwareEvent;
use App\Models\Booking;
use Illuminate\Broadcasting\InteractsWithSockets;

/**
 * Fired when a guest physically checks into the hotel.
 * Triggers folio opening and room status change to 'occupied'.
 */
class GuestCheckedIn extends TenantAwareEvent
{
    use InteractsWithSockets;

    public function __construct(
        public readonly Booking $booking,
    ) {
        parent::__construct();
    }
}
