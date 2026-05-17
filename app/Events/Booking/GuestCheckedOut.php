<?php

declare(strict_types=1);

namespace App\Events\Booking;

use App\Events\TenantAwareEvent;
use App\Models\Booking;
use Illuminate\Broadcasting\InteractsWithSockets;

/**
 * Fired when a guest checks out.
 * Triggers folio closure audit and room status change to 'dirty'.
 */
class GuestCheckedOut extends TenantAwareEvent
{
    use InteractsWithSockets;

    public function __construct(
        public readonly Booking $booking,
    ) {
        parent::__construct();
    }
}
