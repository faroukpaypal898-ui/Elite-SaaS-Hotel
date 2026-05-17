<?php

declare(strict_types=1);

namespace App\Events\Financial;

use App\Events\TenantAwareEvent;
use App\Models\Folio;
use Illuminate\Broadcasting\InteractsWithSockets;

/**
 * Fired when a folio is closed (checkout complete, balance = 0).
 *
 * Listeners:
 *   - PostRevenueEntries (post room revenue to accounting)
 *   - CreateHousekeepingTask (trigger room cleaning)
 *   - ReleaseChannelInventory (release room on OTAs)
 *   - SendReceiptEmail (email checkout receipt to guest)
 */
class FolioClosed extends TenantAwareEvent
{
    use InteractsWithSockets;

    public function __construct(
        public readonly Folio $folio,
    ) {
        parent::__construct();
    }
}
