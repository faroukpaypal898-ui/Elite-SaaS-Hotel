@extends('layouts.admin')

@section('title', 'Guest Profile')
@section('page_title', 'Guest Insights: ' . $guest->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column: Guest Summary -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-3xl border dark:border-slate-700 p-8 shadow-sm">
            <div class="text-center mb-6">
                <div class="w-24 h-24 rounded-3xl bg-indigo-600 flex items-center justify-center text-white text-3xl font-black mx-auto mb-4 shadow-xl shadow-indigo-200 dark:shadow-none">
                    {{ substr($guest->name, 0, 2) }}
                </div>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ $guest->name }}</h3>
                <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">{{ $guest->email }}</p>
                <div class="mt-4 inline-flex items-center gap-2 px-3 py-1 bg-emerald-100 text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-widest">
                    <i class="fas fa-check-circle"></i> Loyal Guest
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 border-t dark:border-slate-700 pt-6">
                <div class="text-center">
                    <div class="text-xl font-black text-slate-800 dark:text-white">{{ $stats['total_stays'] }}</div>
                    <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total Stays</div>
                </div>
                <div class="text-center border-l dark:border-slate-700">
                    <div class="text-xl font-black text-slate-800 dark:text-white">${{ number_format($stats['total_spent'], 2) }}</div>
                    <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Lifetime Value</div>
                </div>
            </div>
        </div>

        <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-200 dark:shadow-none relative overflow-hidden">
            <div class="relative z-10">
                <h4 class="text-xs font-black uppercase tracking-widest opacity-80 mb-1">Loyalty Points</h4>
                <div class="text-4xl font-black mb-4">{{ number_format($guest->loyalty_points_balance) }}</div>
                <p class="text-[10px] font-bold opacity-70 leading-relaxed uppercase tracking-widest">
                    Next Reward Tier: <br>Earn 500 more points for VIP status
                </p>
            </div>
            <i class="fas fa-crown absolute -right-4 -bottom-4 text-8xl opacity-10"></i>
        </div>
    </div>

    <!-- Right Column: Stay History -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-3xl border dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="p-6 border-b dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 flex justify-between items-center">
                <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-widest">Stay History</h3>
                <span class="text-[10px] font-black text-slate-400 bg-white dark:bg-slate-800 px-3 py-1 rounded-full uppercase tracking-widest">{{ $bookings->count() }} Records</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b dark:border-slate-700 uppercase">
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 tracking-widest">Booking #</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 tracking-widest text-center">Dates</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 tracking-widest text-right">Amount</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 tracking-widest text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y dark:divide-slate-700">
                        @foreach($bookings as $booking)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-black text-slate-700 dark:text-slate-300">{{ $booking->booking_number }}</span>
                                <div class="text-[10px] font-bold text-slate-400">{{ $booking->variant->room->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="text-[10px] font-black text-slate-800 dark:text-white uppercase">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('d M, Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="font-black text-slate-800 dark:text-white">${{ number_format($booking->base_amount, 2) }}</div>
                                @if($booking->coupon)
                                <div class="text-[9px] font-bold text-emerald-500 uppercase tracking-widest">Code: {{ $booking->coupon->code }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest {{ $booking->status === 'confirmed' ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
