@extends('layouts.admin')

@section('page_title', 'In-House Guests')

@section('content')
<div class="p-6">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center bg-indigo-50/30 dark:bg-slate-900/50">
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live Guest Directory
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Currently checked-in guests across all rooms</p>
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 border dark:border-slate-600 text-xs font-bold rounded-full shadow-sm">
                    {{ $guests->total() }} Guests In-House
                </span>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-900/80 text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4">Guest Info</th>
                        <th class="px-6 py-4">Room & Branch</th>
                        <th class="px-6 py-4">Stay Dates</th>
                        <th class="px-6 py-4">Loyalty</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($guests as $booking)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-300 font-bold">
                                    {{ substr($booking->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $booking->user->name }}</p>
                                    <p class="text-[10px] text-slate-500 font-medium">#{{ $booking->booking_number }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-slate-700 dark:text-slate-300 font-bold">{{ $booking->variant?->room?->name ?? 'N/A' }}</p>
                            <p class="text-[10px] text-indigo-500 dark:text-indigo-400 font-bold uppercase">{{ $booking->branch?->name ?? 'Main' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                                <span>{{ \Carbon\Carbon::parse($booking->check_in)->format('M d') }}</span>
                                <i class="fa-solid fa-arrow-right text-[10px] text-slate-300"></i>
                                <span>{{ \Carbon\Carbon::parse($booking->check_out)->format('M d') }}</span>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1 italic">{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays($booking->check_out) }} Nights</p>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $loyalty = $booking->user?->loyalty_tier ?? 'basic';
                                $tierColor = match($loyalty) {
                                    'platinum' => 'bg-slate-800 text-slate-100',
                                    'gold' => 'bg-amber-100 text-amber-700',
                                    'silver' => 'bg-slate-100 text-slate-700',
                                    default => 'bg-slate-50 text-slate-400'
                                };
                            @endphp
                            <span class="px-2 py-1 {{ $tierColor }} text-[9px] font-black uppercase rounded shadow-sm border border-black/5">
                                {{ $loyalty }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button class="p-2 bg-slate-100 dark:bg-slate-700 hover:bg-indigo-600 hover:text-white rounded-lg text-slate-600 dark:text-slate-300 transition shadow-sm" title="Post Charge">
                                    <i class="fa-solid fa-plus-circle"></i>
                                </button>
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="p-2 bg-slate-100 dark:bg-slate-700 hover:bg-indigo-600 hover:text-white rounded-lg text-slate-600 dark:text-slate-300 transition shadow-sm" title="View Booking File">
                                    <i class="fa-solid fa-folder-open"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <p class="text-slate-400 text-sm italic font-medium">No guests currently in-house.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
