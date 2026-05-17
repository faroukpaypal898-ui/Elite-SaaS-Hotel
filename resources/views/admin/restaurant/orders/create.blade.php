@extends('layouts.admin')

@section('title', 'New Order')

@section('content')
<div class="w-full">
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-8">
            <h3 class="text-2xl font-black text-slate-800 dark:text-white mb-8">Place New Order</h3>
            
            <form action="{{ route('admin.restaurant.orders.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Select Restaurant</label>
                            <select name="restaurant_id" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm" required>
                                @foreach($restaurants as $restaurant)
                                    <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Order Type</label>
                            <select name="type" id="order_type" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm" onchange="toggleOrderFields()">
                                <option value="table">Table Service</option>
                                <option value="room">Room Service</option>
                                <option value="takeaway">Takeaway</option>
                            </select>
                        </div>

                        <div id="table_field">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Table Number</label>
                            <input type="text" name="table_number" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm" placeholder="e.g. 12">
                        </div>

                        <div id="room_field" class="hidden">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Link to Room Booking</label>
                            <select name="booking_id" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm">
                                <option value="">-- Select Active Booking --</option>
                                @foreach($activeBookings as $booking)
                                    <option value="{{ $booking->id }}">{{ $booking->variant->room->room_number }} - {{ $booking->user->name ?? 'Guest' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Total Amount ($)</label>
                            <input type="number" name="total_amount" step="0.01" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm font-black" placeholder="0.00" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Payment Status</label>
                            <select name="payment_status" id="payment_status" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm">
                                <option value="unpaid">Unpaid</option>
                                <option value="paid">Paid</option>
                                <option value="charged_to_room">Charge to Room</option>
                            </select>
                        </div>

                        <div class="pt-8">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl shadow-lg shadow-indigo-200 dark:shadow-none transition">
                                Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleOrderFields() {
    const type = document.getElementById('order_type').value;
    const tableField = document.getElementById('table_field');
    const roomField = document.getElementById('room_field');
    const paymentStatus = document.getElementById('payment_status');

    if (type === 'room') {
        tableField.classList.add('hidden');
        roomField.classList.remove('hidden');
        // Auto-select "Charge to Room" for room service
        paymentStatus.value = 'charged_to_room';
    } else if (type === 'table') {
        tableField.classList.remove('hidden');
        roomField.classList.add('hidden');
        paymentStatus.value = 'unpaid';
    } else {
        tableField.classList.add('hidden');
        roomField.classList.add('hidden');
        paymentStatus.value = 'paid';
    }
}
</script>
@endsection
