@extends('layouts.admin')

@section('title', __('nav.bookings'))
@section('page_title', __('nav.bookings'))

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('bookings.booking_ledger') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">{{ __('bookings.booking_ledger_desc') }}</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.bookings.calendar') }}" class="px-6 py-4 bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 text-slate-700 dark:text-slate-300 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-sm flex items-center gap-3 hover:border-primary hover:text-primary">
                <i class="fa-solid fa-calendar-days"></i> {{ __('bookings.calendar') }}
            </a>
            <a href="{{ route('admin.bookings.create') }}" class="bg-primary hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-primary/20 flex items-center gap-3">
                <i class="fa-solid fa-plus"></i> {{ __('bookings.new_booking') }}
            </a>
        </div>
    </div>

    {{-- Content Card --}}
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
        {{-- Filters/Search --}}
        <div class="p-8 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="w-full md:w-96">
                @include('partials.search-bar', ['placeholder' => __('common.search') . '...'])
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.showing') }} {{ $bookings->count() }} {{ __('common.of') }} {{ $bookings->total() }} {{ __('common.results') }}</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-50/30 dark:bg-slate-900/30 border-b border-slate-100 dark:border-slate-700">
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('bookings.booking_id') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('admin.guest_name') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('bookings.booking_details') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.total') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.status') }}</th>
                        <th class="px-8 py-6 rtl:text-left ltr:text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($bookings as $booking)
                    <tr class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/50 transition-all">
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="flex flex-col gap-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-black text-slate-900 dark:text-white uppercase">#{{ $booking->booking_number }}</span>
                                    @if($booking->source === 'Booking.com')
                                        <span class="bg-blue-50 text-blue-600 text-[9px] font-black px-2 py-0.5 rounded-full uppercase border border-blue-100">{{ __('bookings.booking_com') }}</span>
                                    @else
                                        <span class="bg-slate-100 text-slate-500 text-[9px] font-black px-2 py-0.5 rounded-full uppercase border border-slate-200">{{ __('bookings.direct') }}</span>
                                    @endif
                                </div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $booking->created_at->format('d M, Y') }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="flex flex-col gap-1">
                                <span class="text-sm font-black text-slate-900 dark:text-white">{{ $booking->user?->name ?? 'Guest' }}</span>
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $booking->user?->email ?? 'N/A' }}</span>
                                @if($booking->user?->whatsapp_phone)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->user->whatsapp_phone) }}" target="_blank" class="text-emerald-500 text-[9px] font-black uppercase flex items-center gap-1.5 hover:underline">
                                        <i class="fa-brands fa-whatsapp"></i> {{ $booking->user->whatsapp_phone }}
                                    </a>
                                @endif
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="flex flex-col gap-1">
                                <span class="text-xs font-black text-primary uppercase tracking-widest">{{ $booking->variant?->room?->name ?? 'N/A' }}</span>
                                <div class="flex items-center gap-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                    <span>{{ $booking->check_in }}</span>
                                    <i class="fa-solid fa-arrow-right text-[8px] opacity-30"></i>
                                    <span>{{ $booking->check_out }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <span class="text-sm font-black text-slate-900 dark:text-white tracking-tighter">${{ number_format($booking->total_amount, 2) }}</span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            @php
                                $statusConfig = [
                                    'confirmed' => ['class' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'label' => __('bookings.confirmed')],
                                    'pending' => ['class' => 'bg-amber-50 text-amber-600 border-amber-100', 'label' => __('bookings.pending')],
                                    'cancel_pending' => ['class' => 'bg-rose-50 text-rose-600 border-rose-100 animate-pulse', 'label' => __('bookings.cancel_requested')],
                                    'cancelled' => ['class' => 'bg-slate-100 text-slate-500 border-slate-200', 'label' => __('bookings.cancelled')],
                                ];
                                $config = $statusConfig[$booking->status] ?? ['class' => 'bg-slate-50 text-slate-400 border-slate-100', 'label' => $booking->status];
                            @endphp
                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $config['class'] }}">
                                {{ $config['label'] }}
                            </span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-left ltr:text-right">
                            <div class="flex items-center rtl:justify-start ltr:justify-end gap-3">
                                <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="hidden md:block">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="expected_version" value="{{ $booking->version }}">
                                    <select name="status" onchange="this.form.submit()" class="text-[9px] font-black uppercase tracking-widest border-2 border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-900 rounded-xl px-4 py-2 outline-none focus:border-primary cursor-pointer transition-all">
                                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>{{ __('bookings.set_pending') }}</option>
                                        <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>{{ __('bookings.confirm_stay') }}</option>
                                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>{{ __('bookings.final_cancel') }}</option>
                                    </select>
                                </form>
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="w-10 h-10 rounded-2xl bg-slate-50 dark:bg-slate-900 text-slate-400 hover:text-primary hover:bg-primary/10 flex items-center justify-center transition-all border border-slate-100 dark:border-slate-700">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.bookings.invoice', $booking) }}" download class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-900/20 text-rose-500 hover:bg-rose-500 hover:text-white flex items-center justify-center transition-all border border-rose-100/50 dark:border-rose-900/30">
                                    <i class="fa-solid fa-file-pdf text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-24 text-center">
                            <div class="flex flex-col items-center gap-6">
                                <div class="w-24 h-24 rounded-[2.5rem] bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-200 dark:text-slate-700 shadow-inner">
                                    <i class="fa-solid fa-calendar-xmark text-5xl"></i>
                                </div>
                                <div class="space-y-2">
                                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('common.no_records') }}</h3>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">{{ __('bookings.no_bookings') }}</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
            {{ $bookings->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
