<?php

declare(strict_types=1);

namespace App\Events\Booking;

use App\Events\TenantAwareEvent;
use App\Models\Booking;
use Illuminate\Broadcasting\InteractsWithSockets;

/**
 * Fired when a new booking is created in the system.
 */
class BookingCreated extends TenantAwareEvent
{
    use InteractsWithSockets;

    public function __construct(
        public readonly Booking $booking,
    ) {
        parent::__construct();
    }
}
