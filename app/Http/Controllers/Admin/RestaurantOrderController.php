<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RestaurantOrder;
use App\Models\Restaurant;
use App\Models\Booking;

class RestaurantOrderController extends Controller
{
    public function index()
    {
        $orders = RestaurantOrder::with(['restaurant', 'user', 'booking.variant.room'])
            ->latest()
            ->paginate(15);
        return view('admin.restaurant.orders.index', compact('orders'));
    }

    public function kds()
    {
        // Kitchen Display System - show pending and preparing orders
        $orders = RestaurantOrder::with(['items.menuItem', 'restaurant'])
            ->whereIn('status', ['pending', 'preparing'])
            ->orderBy('created_at', 'asc')
            ->get();
        return view('admin.restaurant.orders.kds', compact('orders'));
    }

    public function updateStatus(Request $request, RestaurantOrder $order)
    {
        $request->validate(['status' => 'required|in:pending,preparing,ready,delivered,cancelled']);
        
        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update(['status' => $newStatus]);

        // Deduct inventory if status changed to 'preparing'
        if ($oldStatus === 'pending' && $newStatus === 'preparing') {
            $inventoryService = app(\App\Services\InventoryService::class);
            foreach ($order->items as $orderItem) {
                $menuItem = $orderItem->menuItem;
                foreach ($menuItem->ingredients as $ingredient) {
                    $totalNeeded = $ingredient->quantity_needed * $orderItem->quantity;
                    $inventoryService->adjustStock(
                        $ingredient->inventoryItem,
                        $totalNeeded,
                        'out',
                        'RestaurantOrder',
                        $order->id,
                        "Consumed for Order #{$order->id}"
                    );
                }
            }
        }

        return back()->with('success', 'Order status updated.');
    }

    public function create()
    {
        $restaurants = Restaurant::where('is_active', true)->get();
        // Active bookings for room charging
        $activeBookings = Booking::where('status', 'confirmed')
            ->with(['user', 'variant.room'])
            ->get();
            
        return view('admin.restaurant.orders.create', compact('restaurants', 'activeBookings'));
    }

    public function store(Request $request)
    {
        // Simple store logic for demo
        $order = RestaurantOrder::create([
            'restaurant_id' => $request->restaurant_id,
            'hotel_id' => session('impersonating_hotel', auth()->user()->hotel_id),
            'user_id' => $request->user_id,
            'booking_id' => $request->booking_id,
            'table_number' => $request->table_number,
            'type' => $request->type,
            'total_amount' => $request->total_amount,
            'payment_status' => $request->payment_status ?? 'unpaid',
            'status' => 'pending'
        ]);

        return redirect()->route('admin.restaurant.orders.index')->with('success', 'Order placed.');
    }

    public function reports()
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        $dailySales = RestaurantOrder::where('hotel_id', $hotelId)
            ->where('payment_status', '!=', 'cancelled')
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        $topItems = \App\Models\RestaurantOrderItem::whereHas('order', function($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            })
            ->with('menuItem')
            ->selectRaw('menu_item_id, SUM(quantity) as total_qty, SUM(quantity * unit_price) as total_revenue')
            ->groupBy('menu_item_id')
            ->orderBy('total_qty', 'desc')
            ->limit(10)
            ->get();

        return view('admin.restaurant.reports.index', compact('dailySales', 'topItems'));
    }
}
