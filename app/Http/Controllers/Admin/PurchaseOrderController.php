<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\InventoryItem;
use App\Services\InventoryService;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $orders = PurchaseOrder::with('supplier')->latest()->paginate(15);
        return view('admin.inventory.purchase_orders.index', compact('orders'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $items = InventoryItem::all();
        return view('admin.inventory.purchase_orders.create', compact('suppliers', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'items' => 'required|array|min:1'
        ]);

        $order = PurchaseOrder::create([
            'hotel_id' => session('impersonating_hotel', auth()->user()->hotel_id),
            'supplier_id' => $request->supplier_id,
            'status' => 'draft',
            'total_amount' => 0 // Will update after items
        ]);

        $total = 0;
        foreach ($request->items as $itemData) {
            $order->items()->create([
                'inventory_item_id' => $itemData['id'],
                'quantity' => $itemData['qty'],
                'unit_price' => $itemData['price']
            ]);
            $total += $itemData['qty'] * $itemData['price'];
        }

        $order->update(['total_amount' => $total]);

        return redirect()->route('admin.inventory.purchase-orders.index')->with('success', 'Purchase Order created.');
    }

    public function receive(PurchaseOrder $purchaseOrder, InventoryService $inventoryService)
    {
        $inventoryService->receivePurchaseOrder($purchaseOrder);
        return back()->with('success', 'Purchase Order items received and inventory updated.');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'received') {
            return back()->with('error', 'Cannot delete received orders.');
        }
        $purchaseOrder->delete();
        return back()->with('success', 'Order deleted.');
    }
}
