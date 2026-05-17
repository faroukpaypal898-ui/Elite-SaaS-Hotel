<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Base class for all domain events.
 *
 * Captures tenant context automatically at dispatch time.
 * Per projectArchitecture.md §6.1.
 */
abstract class TenantAwareEvent
{
    use Dispatchable, SerializesModels;

    public readonly int $hotelId;
    public readonly ?int $branchId;
    public readonly ?int $userId;

    public function __construct()
    {
        $this->hotelId = (int) app('tenantId', 0);
        $this->branchId = app('branchId') ? (int) app('branchId') : null;
        $this->userId = auth()->id();
    }
}
