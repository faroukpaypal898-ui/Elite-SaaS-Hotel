<?php

namespace App\Observers;

use App\Models\ServiceRequest;

class ServiceRequestObserver
{
    public function updated(ServiceRequest $serviceRequest): void
    {
        if ($serviceRequest->type !== 'laundry') return;

        $metadata = $serviceRequest->metadata;
        if (!isset($metadata['inventory_item_id']) || !isset($metadata['quantity'])) return;

        $item = \App\Models\InventoryItem::find($metadata['inventory_item_id']);
        if (!$item) return;

        $movementService = app(\App\Services\LinenMovementService::class);

        // Transition: Open -> In Progress (Dispatch to Laundry)
        if ($serviceRequest->wasChanged('status') && $serviceRequest->status === 'in_progress' && $serviceRequest->getOriginal('status') === 'open') {
            $movementService->dispatchToLaundry($item, $metadata['quantity']);
        }

        // Transition: In Progress -> Resolved (Complete Laundry)
        if ($serviceRequest->wasChanged('status') && $serviceRequest->status === 'resolved' && $serviceRequest->getOriginal('status') === 'in_progress') {
            $movementService->completeLaundry($item, $metadata['quantity']);
        }
    }

    /**
     * Handle the ServiceRequest "deleted" event.
     */
    public function deleted(ServiceRequest $serviceRequest): void
    {
        //
    }

    /**
     * Handle the ServiceRequest "restored" event.
     */
    public function restored(ServiceRequest $serviceRequest): void
    {
        //
    }

    /**
     * Handle the ServiceRequest "force deleted" event.
     */
    public function forceDeleted(ServiceRequest $serviceRequest): void
    {
        //
    }
}
