@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-end">
        <div>
            <p class="text-sm text-slate-500 font-medium">Operations Division</p>
            <h1 class="text-2xl font-bold text-slate-800">Front Office Command Center</h1>
        </div>
        <div class="flex gap-3">
            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold border border-emerald-200">System Live</span>
            <span class="text-slate-400 text-sm italic">{{ now()->format('l, d M Y') }}</span>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-50 rounded-xl">
                    <i class="fa-solid fa-plane-arrival text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Expected Arrivals</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $expectedArrivals }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-rose-50 rounded-xl">
                    <i class="fa-solid fa-plane-departure text-rose-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Expected Departures</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $expectedDepartures }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-amber-50 rounded-xl">
                    <i class="fa-solid fa-bed text-amber-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">In-House Guests</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $inHouseGuests }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-teal-50 rounded-xl">
                    <i class="fa-solid fa-door-open text-teal-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Available Rooms</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $availableRooms }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Arrivals Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Todays Arrivals</h3>
                <a href="{{ route('admin.front-office.arrivals') }}" class="text-primary text-sm font-bold hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-widest">
                        <tr>
                            <th class="px-6 py-4">Guest</th>
                            <th class="px-6 py-4">Room Type</th>
                            <th class="px-6 py-4">ETA</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($todaysArrivals as $booking)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 text-sm">{{ $booking->user->name ?? 'Guest' }}</div>
                                <div class="text-[10px] text-slate-400">Booking #{{ $booking->booking_number }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $booking->variant->name ?? 'Unassigned' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="px-3 py-1 bg-primary text-white text-[10px] font-bold rounded-lg uppercase tracking-wider">Manage</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400 text-sm">
                                <i class="fa-solid fa-inbox text-2xl mb-2 opacity-50 block"></i>
                                No arrivals currently expected.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- VIPs / Alerts -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-crown text-amber-400"></i>
                VIP & Priority Guests
            </h3>
            <div class="space-y-4">
                @forelse($vipGuests as $vip)
                <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-bold uppercase">{{ substr($vip->user->name, 0, 2) }}</div>
                    <div>
                        <p class="text-sm font-bold text-slate-800">{{ $vip->user->name }} <span class="capitalize">({{ $vip->user->loyalty_tier }})</span></p>
                        <p class="text-[10px] text-slate-500 italic">Booking #{{ $vip->booking_number }}</p>
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-slate-400 text-sm">
                    No VIP guests currently.
                </div>
                @endforelse
            </div>

            <div class="mt-8">
                <h3 class="font-bold text-slate-800 mb-4 text-sm uppercase tracking-wider">Departmental Tasks</h3>
                <div class="space-y-3">
                    @forelse($tasks as $task)
                    <label class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                        <input type="checkbox" class="rounded text-primary focus:ring-primary">
                        <span class="text-sm text-slate-600">{{ $task->title }}</span>
                    </label>
                    @empty
                    <div class="p-3 text-sm text-slate-400 text-center">No pending tasks.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
