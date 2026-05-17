<?php

namespace App\Observers;

use App\Models\Hotel;
use App\Services\CloudflareService;
use Illuminate\Support\Facades\Log;

class HotelObserver
{
    public function __construct(protected CloudflareService $cloudflare) {}

    /**
     * Handle the Hotel "updated" event.
     */
    public function updated(Hotel $hotel): void
    {
        if ($hotel->isDirty('custom_domain')) {
            $oldDomain = $hotel->getOriginal('custom_domain');
            $newDomain = $hotel->custom_domain;

            if ($oldDomain) {
                $this->cloudflare->removeCustomHostname($oldDomain);
            }

            if ($newDomain) {
                $this->cloudflare->addCustomHostname($newDomain);
            }
        }
    }

    /**
     * Handle the Hotel "deleted" event.
     */
    public function deleted(Hotel $hotel): void
    {
        if ($hotel->custom_domain) {
            $this->cloudflare->removeCustomHostname($hotel->custom_domain);
        }
    }
}
