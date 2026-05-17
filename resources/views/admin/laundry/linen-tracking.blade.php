@extends('layouts.admin')

@section('title', __('laundry.linen_asset_tracking') . ' - ' . ($current_hotel->{{ __('name ?? \'Hotel\'))

@section(\'content\')') }}
<div class="p-8 bg-[#0f172a] min-h-screen text-slate-200" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
        <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
            <h1 class="text-3xl font-black text-white flex items-center gap-4">
                @if(app()->getLocale() == 'ar')
                <span class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center text-slate-400">
                    <i class="fa-solid fa-boxes-stacked text-lg"></i>
                </span>
                @endif
                {{ __('laundry.linen_asset_tracking') }}
                @if(app()->getLocale() != 'ar')
                <span class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center text-slate-400">
                    <i class="fa-solid fa-boxes-stacked text-lg"></i>
                </span>
                @endif
            </h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mt-1">
                {{ app()->getLocale() == 'ar' ? 'إدارة المخزون والمنسوجات الفندقية' : 'Inventory & Textile Management' }}
            </p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('admin.inventory.index') }}" class="px-6 py-2.5 bg-[#1e293b] border border-slate-700 text-white rounded-xl hover:bg-slate-800 transition shadow-sm font-bold flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-sky-400"></i> {{ __('laundry.movement_history') }}
            </a>
            <a href="{{ route('admin.inventory.create', ['category' => 'Linen']) }}" class="px-6 py-2.5 bg-primary text-white rounded-xl hover:bg-primary-hover transition shadow-md font-bold flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> {{ __('laundry.add_new_asset') }}
            </a>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-[#1e293b] border border-slate-800 p-8 rounded-3xl shadow-sm group">
            <div class="flex justify-between items-start mb-6">
                <div class="w-12 h-12 bg-slate-900/50 rounded-2xl flex items-center justify-center text-xl text-emerald-500">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ __('laundry.total_clean') }}</span>
            </div>
            <h3 class="text-4xl font-black text-white mb-1">{{ $linenInventory->sum('current_stock') }}</h3>
            <div class="w-8 h-1 bg-slate-800 rounded-full mt-4 overflow-hidden">
                <div class="h-full bg-emerald-500/40 w-full"></div>
            </div>
        </div>

        <div class="bg-[#1e293b] border border-slate-800 p-8 rounded-3xl shadow-sm group">
            <div class="flex justify-between items-start mb-6">
                <div class="w-12 h-12 bg-slate-900/50 rounded-2xl flex items-center justify-center text-xl text-amber-500">
                    <i class="fa-solid fa-arrows-spin fa-spin-slow"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ __('laundry.in_laundry_cycle') }}</span>
            </div>
            <h3 class="text-4xl font-black text-white mb-1">{{ $linenInventory->sum('dirty_stock') + $linenInventory->sum('in_laundry_stock') }}</h3>
            <div class="w-8 h-1 bg-slate-800 rounded-full mt-4 overflow-hidden">
                <div class="h-full bg-amber-500/40 w-full"></div>
            </div>
        </div>

        <div class="bg-[#1e293b] border border-slate-800 p-8 rounded-3xl shadow-sm group">
            <div class="flex justify-between items-start mb-6">
                <div class="w-12 h-12 bg-slate-900/50 rounded-2xl flex items-center justify-center text-xl text-indigo-500">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ __('laundry.currently_in_use') }}</span>
            </div>
            <h3 class="text-4xl font-black text-white mb-1">{{ $linenInventory->sum('in_rooms_stock') }}</h3>
            <div class="w-8 h-1 bg-slate-800 rounded-full mt-4 overflow-hidden">
                <div class="h-full bg-indigo-500/40 w-full"></div>
            </div>
        </div>
    </div>

    <!-- Asset Tracking Table Style -->
    <div class="bg-[#1e293b] border border-slate-800 rounded-[2.5rem] overflow-hidden shadow-xl mb-10">
        <div class="p-8 border-b border-slate-800 flex flex-col md:flex-row justify-between items-center bg-[#1e293b] gap-4">
            <div class="flex items-center gap-4 flex-1">
                <h3 class="text-lg font-black text-white flex items-center gap-3 whitespace-nowrap">
                    <i class="fa-solid fa-list-check text-primary"></i> {{ __('laundry.detailed_asset_distribution') }}
                </h3>
                <form action="{{ route('admin.laundry.linen-tracking') }}" method="GET" class="relative w-full max-w-xs" id="searchForm">
                    <i class="fa-solid fa-magnifying-glass absolute {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} top-1/2 -translate-y-1/2 text-slate-500"></i>
                    <input type="text" name="search" id="searchInput" oninput="autoSubmit(this)" value="{{ request('search') }}" placeholder="{{ app()->getLocale() == 'ar' ? 'بحث عن أصل...' : 'Search asset...' }}" class="w-full bg-[#0f172a] border-none rounded-xl {{ app()->getLocale() == 'ar' ? 'pr-12 pl-6' : 'pl-12 pr-6' }} py-2 text-xs font-bold focus:ring-2 ring-primary transition text-slate-200">
                </form>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase">{{ __('laundry.clean') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase">{{ __('laundry.dirty') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase">{{ __('laundry.laundry') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase">{{ __('laundry.in_use') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase">{{ __('laundry.damage') }}</span>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                <thead class="bg-[#0f172a] text-[10px] font-black uppercase tracking-widest text-slate-500">
                    <tr>
                        <th class="p-6">{{ __('laundry.asset_name_category') }}</th>
                        <th class="p-6">{{ __('laundry.total_stock') }}</th>
                        <th class="p-6">{{ __('laundry.distribution_map') }}</th>
                        <th class="p-6 text-center">{{ __('laundry.status_counts') }}</th>
                        <th class="p-6 {{ app()->getLocale() == 'ar' ? 'text-left' : 'text-right' }}">{{ __('laundry.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($linenInventory as $asset)
                    <tr class="hover:bg-slate-800/40 transition-colors group">
                        <td class="p-6">
                            <div class="font-bold text-white text-base mb-1">{{ $asset->name }}</div>
                            <div class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">
                                <i class="fa-solid {{ $asset->category === 'Uniform' ? 'fa-user-tie' : ($asset->category === 'Furnishing' ? 'fa-rug' : 'fa-shirt {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                                {{ __('inventory.' . strtolower($asset->category)) }}
                            </div>
                        </td>
                        <td class="p-6">
                            <div class="font-black text-white text-lg">{{ $asset->total_stock }}</div>
                            <div class="text-[10px] text-slate-500 font-bold uppercase">{{ $asset->unit }}</div>
                        </td>
                        <td class="p-6 w-1/3">
                            @php $total = max($asset->total_stock, 1); @endphp
                            <div class="flex h-3 w-full rounded-full overflow-hidden bg-slate-900 border border-slate-800">
                                <div class="h-full bg-emerald-500 transition-all duration-1000" style="width: {{ ($asset->current_stock / $total) * 100 }}%"></div>
                                <div class="h-full bg-amber-500 transition-all duration-1000" style="width: {{ ($asset->dirty_stock / $total) * 100 }}%"></div>
                                <div class="h-full bg-blue-500 transition-all duration-1000" style="width: {{ ($asset->in_laundry_stock / $total) * 100 }}%"></div>
                                <div class="h-full bg-indigo-500 transition-all duration-1000" style="width: {{ ($asset->in_rooms_stock / $total) * 100 }}%"></div>
                                <div class="h-full bg-rose-500 transition-all duration-1000" style="width: {{ ($asset->damaged_stock / $total) * 100 }}%"></div>
                            </div>
                        </td>
                        <td class="p-6">
                            <div class="flex justify-center gap-4 text-center">
                                <div>
                                    <p class="text-xs font-black text-emerald-500">{{ $asset->current_stock }}</p>
                                    <p class="text-[8px] font-bold text-slate-500 uppercase">{{ __('laundry.clean') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-amber-500">{{ $asset->dirty_stock }}</p>
                                    <p class="text-[8px] font-bold text-slate-500 uppercase">{{ __('laundry.dirty') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-blue-500">{{ $asset->in_laundry_stock }}</p>
                                    <p class="text-[8px] font-bold text-slate-500 uppercase">{{ __('laundry.laundry') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-indigo-500">{{ $asset->in_rooms_stock }}</p>
                                    <p class="text-[8px] font-bold text-slate-500 uppercase">{{ __('laundry.in_use') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-6 {{ app()->getLocale() == 'ar' ? 'text-left' : 'text-right' }}">
                            <a href="{{ route('admin.inventory.edit', $asset->id) }}" class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-500 hover:text-white hover:bg-primary transition-all {{ app()->getLocale() == 'ar' ? 'mr-auto' : 'ml-auto' }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach') }}
                </tbody>
            </table>
        </div>
        <div class="p-8 bg-[#1e293b] border-t border-slate-800">
            {{ $linenInventory->links() }}
        </div>
    </div>
</div>

<style>
    .fa-spin-slow {
        animation: spin 8s linear infinite;
    }
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
@endsection
