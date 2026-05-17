@extends('layouts.admin')

@section('page_title', __('nav.arrivals_check_in'))

@section('content')
<div class="p-6">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white">{{ __('admin.expected_arrivals') }}</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ __('admin.guests_scheduled_for_check_in', ['date' => now()->translatedFormat('l, d M Y')]) }}</p>
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 text-xs font-bold rounded-full">
                    {{ __('admin.guests_count', ['count' => $arrivals->total()]) }}
                </span>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4">{{ __('admin.guest') }}</th>
                        <th class="px-6 py-4">{{ __('admin.room_type') }}</th>
                        <th class="px-6 py-4">{{ __('admin.booking_number') }}</th>
                        <th class="px-6 py-4">{{ __('admin.status') }}</th>
                        <th class="px-6 py-4 text-right">{{ __('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($arrivals as $booking)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-700 dark:text-indigo-300 font-bold text-xs">
                                    {{ substr($booking->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $booking->user->name }}</p>
                                    <p class="text-[10px] text-slate-500 dark:text-slate-400">{{ $booking->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-slate-700 dark:text-slate-300 font-medium">{{ $booking->variant->name }}</p>
                            <p class="text-[10px] text-slate-500 dark:text-slate-400 italic">{{ __('admin.check_in') }}: {{ $booking->check_in }}</p>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-indigo-600 dark:text-indigo-400 font-bold">
                            {{ $booking->booking_number }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300 text-[10px] font-bold rounded uppercase tracking-wider">
                                {{ __('bookings.status_' . $booking->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <form action="{{ route('admin.front-office.check-in', $booking) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="expected_version" value="{{ $booking->version }}">
                                <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold transition shadow-sm">
                                    {{ __('admin.check_in_action') }}
                                </button>
                            </form>
                            <button class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center opacity-40">
                                <i class="fa-solid fa-plane-arrival text-4xl mb-3 text-slate-300"></i>
                                <p class="text-sm text-slate-500 font-medium">{{ __('admin.no_expected_arrivals') }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($arrivals->hasPages())
        <div class="p-6 border-t border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
            {{ $arrivals->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
