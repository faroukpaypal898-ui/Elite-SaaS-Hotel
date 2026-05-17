<?php

namespace App\Services;

use App\Models\InventoryItem;
use Illuminate\Support\Facades\DB;

class LinenMovementService
{
    /**
     * Move linen from dirty stock to in-laundry stock
     */
    public function dispatchToLaundry(InventoryItem $item, int $qty)
    {
        return DB::transaction(function () use ($item, $qty) {
            return $item->dispatchToLaundry($qty);
        });
    }

    /**
     * Move linen from in-laundry stock to clean (current) stock
     */
    public function completeLaundry(InventoryItem $item, int $qty)
    {
        return DB::transaction(function () use ($item, $qty) {
            return $item->returnFromLaundry($qty);
        });
    }

    /**
     * Move linen from clean stock to rooms (In Use)
     */
    public function deployToRooms(InventoryItem $item, int $qty)
    {
        return DB::transaction(function () use ($item, $qty) {
            return $item->deployToRooms($qty);
        });
    }

    /**
     * Move linen from rooms to dirty stock (Collection)
     */
    public function collectDirty(InventoryItem $item, int $qty)
    {
        return DB::transaction(function () use ($item, $qty) {
            return $item->collectDirty($qty);
        });
    }

    /**
     * Report damage from any state
     */
    public function reportDamage(InventoryItem $item, int $qty, string $fromState = 'current_stock')
    {
        return DB::transaction(function () use ($item, $qty, $fromState) {
            return $item->reportDamage($qty, $fromState);
        });
    }
}
