@extends('layouts.admin')

@section('title', __('customers.customer_profile') . ' - ' . $customer->name)
@section('page_title', __('customers.customer_profile'))

@section('content')
<div class="space-y-8">

    {{-- ── Header Section ───────────────────────────────────────────── --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center space-x-5">
            <div class="w-16 h-16 rounded-2xl bg-indigo-600 flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-indigo-200 dark:shadow-none">
                {{ substr($customer->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-slate-800 dark:text-white">{{ $customer->name }}</h2>
                <p class="text-slate-500 dark:text-slate-400 font-medium">{{ __('customers.customer_since') }} {{ $customer->created_at->format('M d, Y') }}</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
             <a href="{{ route('admin.customers.index') }}" class="px-5 py-2.5 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 transition shadow-sm">
                Back to List
            </a>
        </div>
    </div>

    {{-- ── Stats Cards ──────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('admin.total_bookings') }}</p>
            <p class="text-3xl font-extrabold text-slate-800 dark:text-white">{{ $customer->bookings->count() }}</p>
        </div>
        @php
            $totalSpent = $customer->bookings->where('payment_status', 'paid')->sum('total_amount');
        @endphp
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('customers.total_lifetime_spend') }}</p>
            <p class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">${{ number_format($totalSpent, 2) }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('common.email') }}</p>
            <p class="text-lg font-bold text-slate-800 dark:text-white truncate">{{ $customer->email }}</p>
        </div>
    </div>

    {{-- ── Booking History Table ─────────────────────────────────────── --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/20">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white">{{ __('customers.booking_history') }}</h3>
            <span class="px-3 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg text-xs font-bold">{{ __('customers.latest_to_oldest') }}</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-xs font-bold text-slate-400 uppercase tracking-wider border-b dark:border-slate-700">
                    <tr>
                        <th class="px-6 py-4">{{ __('bookings.booking_id') }}</th>
                        <th class="px-6 py-4">{{ __('admin.room') }}</th>
                        <th class="px-6 py-4">{{ __('common.date') }}</th>
                        <th class="px-6 py-4">{{ __('common.amount') }}</th>
                        <th class="px-6 py-4">{{ __('common.status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                    @forelse($customer->bookings as $booking)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                        <td class="px-6 py-4">
                            <span class="text-xs font-mono font-bold text-indigo-600">{{ $booking->booking_number }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $booking->variant->room->name ?? 'N/A' }}</div>
                            <div class="text-[10px] text-slate-400">{{ $booking->variant->name ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-xs text-slate-600 dark:text-slate-400 font-medium">
                                {{ \Carbon\Carbon::parse($booking->check_in)->format('M d') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-extrabold text-slate-800 dark:text-white">${{ number_format($booking->total_amount, 2) }}</span>
                        </td>
                        <td class="px-6 py-4">
                             @php
                                $colors = ['confirmed' => 'emerald', 'pending' => 'amber', 'cancelled' => 'red', 'completed' => 'indigo', 'cancel_pending' => 'orange'];
                                $color = $colors[$booking->status] ?? 'slate';
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-{{ $color }}-50 dark:bg-{{ $color }}-900/20 text-{{ $color }}-600 dark:text-{{ $color }}-400 uppercase tracking-widest">
                                {{ __('bookings.' . $booking->status) ?? str_replace('_', ' ', $booking->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic text-sm">{{ __('customers.no_bookings_found') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
