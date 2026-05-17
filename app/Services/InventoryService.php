<?php

namespace App\Services;

use App\Models\InventoryItem;
use App\Models\StockMovement;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function adjustStock(InventoryItem $item, float $quantity, string $type, string $refType = null, int $refId = null, string $notes = null)
    {
        return DB::transaction(function () use ($item, $quantity, $type, $refType, $refId, $notes) {
            // Record movement
            StockMovement::create([
                'inventory_item_id' => $item->id,
                'type' => $type,
                'quantity' => $quantity,
                'reference_type' => $refType,
                'reference_id' => $refId,
                'notes' => $notes
            ]);

            // Update current stock
            if ($type === 'in') {
                $item->increment('current_stock', $quantity);
            } elseif ($type === 'out') {
                $item->decrement('current_stock', $quantity);
            } elseif ($type === 'adjustment') {
                $item->update(['current_stock' => $quantity]);
            }

            return $item->fresh();
        });
    }

    public function receivePurchaseOrder(PurchaseOrder $order)
    {
        if ($order->status === 'received') return $order;

        return DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $this->adjustStock(
                    $item->inventoryItem,
                    $item->quantity,
                    'in',
                    'PurchaseOrder',
                    $order->id,
                    "Received from PO #{$order->id}"
                );

                // Update last purchase price
                $item->inventoryItem->update(['last_purchase_price' => $item->unit_price]);
            }

            $order->update([
                'status' => 'received',
                'received_at' => now()
            ]);

            return $order;
        });
    }
}
