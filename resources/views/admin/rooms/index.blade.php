@extends('layouts.admin')

@section('title', __('nav.manage_rooms'))
@section('page_title', __('nav.manage_rooms'))

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
        <div class="space-y-2">
            <h1 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('nav.manage_rooms') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 font-medium">{{ $rooms->total() }} {{ __('common.results') }} {{ __('rooms.found') }}</p>
        </div>
        
        <div class="flex flex-col md:flex-row items-center gap-6">
            @php
                $hotel = $current_hotel ?? auth()->user()->hotel;
                $used = $rooms->count();
                $max = $hotel ? $hotel->maxRooms() : 0;
                $percent = $max > 0 ? min(100, ($used / $max) * 100) : 0;
            @endphp
            
            @if($hotel && $hotel->subscriptionPlan)
            <div class="flex flex-col items-center md:items-end gap-2 px-6 py-3 bg-white dark:bg-slate-800 rounded-[1.5rem] border border-slate-100 dark:border-slate-700 shadow-sm">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('subscription.plan_usage') }}</span>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-black text-slate-900 dark:text-white">{{ $used }} / {{ $max }}</span>
                    <div class="w-24 h-2 bg-slate-100 dark:bg-slate-900 rounded-full overflow-hidden shadow-inner">
                        <div class="h-full {{ $percent > 90 ? 'bg-rose-500' : ($percent > 70 ? 'bg-amber-500' : 'bg-primary') }} transition-all duration-1000 shadow-lg shadow-primary/20" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            </div>
            @endif

            <a href="{{ route('admin.rooms.create') }}" class="w-full md:w-auto bg-primary hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-primary/20 flex items-center justify-center gap-3 {{ ($hotel && !$hotel->canAddRoom()) ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
                <i class="fa-solid {{ ($hotel && !$hotel->canAddRoom()) ? 'fa-lock' : 'fa-plus' }}"></i>
                {{ __('rooms.add_room') }}
            </a>
        </div>
    </div>

    @if($hotel && !$hotel->canAddRoom())
    <div class="p-6 bg-amber-50 dark:bg-amber-900/20 border-2 border-dashed border-amber-200 dark:border-amber-800 rounded-[2rem] flex flex-col md:flex-row items-center justify-between gap-6 animate-pulse">
        <div class="flex items-center gap-4 text-amber-800 dark:text-amber-300">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <div>
                <strong class="block text-sm uppercase tracking-widest font-black">{{ __('subscription.limit_reached') }}</strong>
                <p class="text-xs font-medium opacity-80">{{ __('subscription.used_all_rooms') }} {{ $max }} {{ __('rooms.rooms') }}. {{ __('subscription.upgrade_to_add') }}</p>
            </div>
        </div>
        <a href="{{ route('admin.subscription.index') }}" class="bg-amber-800 text-white px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-black transition-all">
            {{ __('subscription.upgrade_plan') }}
        </a>
    </div>
    @endif

    {{-- Filters & Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
        {{-- Search Bar --}}
        <div class="p-8 border-b border-slate-50 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/20">
            @include('partials.search-bar', ['placeholder' => __('common.search') . '...'])
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700">
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.id') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.name') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('rooms.variants') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.status') }}</th>
                        <th class="px-8 py-6 rtl:text-left ltr:text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($rooms as $room)
                    <tr class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/50 transition-all">
                        <td class="px-8 py-6 whitespace-nowrap">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 dark:bg-slate-900 px-3 py-1 rounded-lg">#{{ $room->id }}</span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-primary/5 text-primary flex items-center justify-center text-xl shadow-inner">
                                    <i class="fa-solid fa-bed"></i>
                                </div>
                                <div>
                                    <span class="text-sm font-black text-slate-900 dark:text-white group-hover:text-primary transition-colors block">{{ $room->name }}</span>
                                    <span class="text-[10px] text-slate-500 font-bold uppercase tracking-widest"><i class="fa-solid fa-building mr-1"></i> {{ $room->branch->name ?? 'No Branch' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <span class="inline-flex px-3 py-1 rounded-full bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-[10px] font-black uppercase tracking-widest border border-indigo-100 dark:border-indigo-800/50">
                                {{ $room->variants->count() }} {{ __('rooms.variants') }}
                            </span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="flex items-center gap-2 text-emerald-500">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                                <span class="text-[10px] font-black uppercase tracking-widest">{{ __('common.active') }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-left ltr:text-right">
                            <div class="flex items-center rtl:justify-start ltr:justify-end gap-2">
                                <a href="{{ route('admin.rooms.edit', $room) }}" class="w-10 h-10 rounded-2xl bg-slate-50 dark:bg-slate-900 text-slate-400 hover:text-primary hover:bg-primary/10 flex items-center justify-center transition-all border border-slate-100 dark:border-slate-700">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('{{ __('rooms.delete_confirm') ?? 'Delete this room and all its variants?' }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-900/20 text-rose-500 hover:bg-rose-500 hover:text-white flex items-center justify-center transition-all border border-rose-100/50 dark:border-rose-900/30">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-24 text-center">
                            <div class="flex flex-col items-center gap-6">
                                <div class="w-24 h-24 rounded-[2.5rem] bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-200 dark:text-slate-700 shadow-inner">
                                    <i class="fa-solid fa-bed text-5xl"></i>
                                </div>
                                <div class="space-y-2">
                                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('common.no_records') }}</h3>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">{{ __('rooms.no_rooms') }}</p>
                                </div>
                                <a href="{{ route('admin.rooms.create') }}" class="bg-primary hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-primary/20 flex items-center gap-3">
                                    <i class="fa-solid fa-plus"></i> {{ __('rooms.add_room') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rooms->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
            {{ $rooms->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
