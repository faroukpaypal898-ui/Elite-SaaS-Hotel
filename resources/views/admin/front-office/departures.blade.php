@extends('layouts.admin')

@section('page_title', 'Departures & Check-Out')

@section('content')
<div class="p-6">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white">Today's Expected Departures</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Guests scheduled for check-out on {{ now()->format('l, d M Y') }}</p>
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-300 text-xs font-bold rounded-full">
                    {{ $departures->total() }} Departures
                </span>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4">Guest</th>
                        <th class="px-6 py-4">Room #</th>
                        <th class="px-6 py-4">Balance</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($departures as $booking)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center text-rose-700 dark:text-rose-300 font-bold text-xs">
                                    {{ substr($booking->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $booking->user->name }}</p>
                                    <p class="text-[10px] text-slate-500 dark:text-slate-400">Booking #{{ $booking->booking_number }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-slate-700 dark:text-slate-300 font-bold">{{ $booking->variant?->room?->name ?? 'N/A' }}</p>
                            <p class="text-[10px] text-slate-500 dark:text-slate-400 italic">{{ $booking->variant?->name ?? 'N/A' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold {{ $booking->payment_status === 'paid' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ number_format($booking->total_amount, 2) }} {{ $booking->currency_code }}
                            </p>
                            <p class="text-[10px] text-slate-400 font-medium uppercase tracking-tighter">{{ $booking->payment_status }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300 text-[10px] font-bold rounded uppercase tracking-wider">
                                Checked-In
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <form action="{{ route('admin.front-office.check-out', $booking) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="expected_version" value="{{ $booking->version }}">
                                <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold transition shadow-sm">
                                    Check-Out
                                </button>
                            </form>
                            <a href="{{ route('admin.bookings.index', ['search' => $booking->booking_number]) }}" class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center opacity-40">
                                <i class="fa-solid fa-plane-departure text-4xl mb-3 text-slate-300"></i>
                                <p class="text-sm text-slate-500 font-medium">No expected departures for today.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
