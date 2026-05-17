@extends('layouts.admin')

@section('title', __('marketing.guest_crm'))
@section('page_title', __('marketing.customer_insights'))

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ __('marketing.guest_base') }}</h2>
    <p class="text-slate-500 text-sm font-medium mt-1">{{ __('marketing.crm_desc') }}</p>
</div>

<div class="bg-white dark:bg-slate-800 rounded-3xl border dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/50 border-b dark:border-slate-700">
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest">{{ __('marketing.guest_info') }}</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest text-center">{{ __('marketing.total_stays') }}</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest text-right">{{ __('marketing.lifetime_spent') }}</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest text-center">{{ __('marketing.loyalty_balance') }}</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest">{{ __('common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y dark:divide-slate-700">
                @foreach($guests as $guest)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/50 transition-colors group">
                    <td class="px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-600 font-black text-sm uppercase">
                                {{ substr($guest->name, 0, 2) }}
                            </div>
                            <div>
                                <div class="text-sm font-black text-slate-800 dark:text-white">{{ $guest->name }}</div>
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">{{ $guest->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5 text-center">
                        <span class="px-2.5 py-1 bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-300 rounded-lg text-[10px] font-black uppercase tracking-widest">
                            {{ $guest->bookings_count }} {{ __('marketing.stays') }}
                        </span>
                    </td>
                    <td class="px-6 py-5 text-right font-black text-slate-800 dark:text-white">
                        <span class="text-xs mr-0.5 text-slate-400 font-bold">$</span>{{ number_format($guest->bookings_sum_base_amount, 2) }}
                    </td>
                    <td class="px-6 py-5 text-center">
                        <div class="flex flex-col items-center">
                            <span class="text-xs font-black text-amber-500">{{ number_format($guest->loyalty_points_balance) }}</span>
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">{{ __('marketing.points') }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        <a href="{{ route('admin.marketing.crm.show', $guest) }}" class="p-2 bg-slate-100 dark:bg-slate-900 hover:bg-primary hover:text-white text-slate-500 rounded-xl transition-all shadow-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
