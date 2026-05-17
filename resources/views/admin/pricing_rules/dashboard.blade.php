@extends('layouts.admin')

@section('title', 'Pricing Intelligence Dashboard')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Pricing Intelligence</h1>
            <p class="text-slate-500 mt-2">14-day projected prices powered by dynamic rules and occupancy AI.</p>
        </div>
        <div class="flex items-center gap-4">
            <form action="{{ route('admin.pricing-rules.dashboard.refresh') }}" method="POST">
                @csrf
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-indigo-100 dark:shadow-none transition flex items-center gap-2">
                    <i class="fa-solid fa-rotate"></i> Refresh Projections
                </button>
            </form>
            <a href="{{ route('admin.pricing-rules.index') }}" class="bg-slate-900 dark:bg-slate-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:opacity-90 transition flex items-center gap-2 shadow-lg">
                <i class="fa-solid fa-sliders"></i> Manage Rules
            </a>
        </div>
    </div>

    @if($projectedPrices->isEmpty())
    <div class="bg-white dark:bg-slate-800 rounded-[40px] border border-slate-100 dark:border-slate-700 p-20 text-center shadow-sm">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-[32px] bg-amber-50 dark:bg-amber-900/20 text-amber-500 mb-8 shadow-xl shadow-amber-100 dark:shadow-none">
            <i class="fa-solid fa-chart-line-down text-4xl"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-800 dark:text-white mb-3">No Projections Generated</h3>
        <p class="text-slate-500 dark:text-slate-400 max-w-md mx-auto mb-10 leading-relaxed">The system needs to calculate dynamic rates based on your current occupancy and seasonal rules.</p>
        <button class="bg-indigo-600 text-white px-10 py-5 rounded-3xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-100 transition-all active:scale-95">
            Initialize AI Engine
        </button>
    </div>
    @else
    <!-- Legend & Filters -->
    <div class="flex flex-wrap items-center gap-8 mb-10 bg-white dark:bg-slate-800 px-8 py-4 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 rounded-full bg-slate-200 dark:bg-slate-600"></span>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Base Rate</span>
        </div>
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 rounded-full bg-indigo-500 shadow-lg shadow-indigo-200"></span>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">AI Projected</span>
        </div>
        <div class="h-4 w-px bg-slate-100 dark:bg-slate-700 mx-2"></div>
        <div class="flex items-center gap-2 text-emerald-600">
            <i class="fa-solid fa-arrow-up text-xs"></i>
            <span class="text-[10px] font-black uppercase tracking-widest">Surge</span>
        </div>
        <div class="flex items-center gap-2 text-rose-600">
            <i class="fa-solid fa-arrow-down text-xs"></i>
            <span class="text-[10px] font-black uppercase tracking-widest">Discount</span>
        </div>
    </div>

    <!-- Projected Calendar List -->
    <div class="grid grid-cols-1 gap-8">
        @foreach($projectedPrices as $date => $prices)
        @php
            $carbonDate = \Carbon\Carbon::parse($date);
            $isWeekend = $carbonDate->isWeekend();
        @endphp
        <div class="bg-white dark:bg-slate-800 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden group hover:shadow-2xl transition-all duration-500">
            <div class="flex items-center justify-between px-10 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-50 dark:border-slate-700">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white dark:bg-slate-800 rounded-2xl flex flex-col items-center justify-center shadow-sm border border-slate-100 dark:border-slate-700">
                        <span class="text-[10px] font-black uppercase text-indigo-500 leading-none mb-1">{{ $carbonDate->format('M') }}</span>
                        <span class="text-lg font-black text-slate-800 dark:text-white leading-none">{{ $carbonDate->format('d') }}</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-800 dark:text-white">{{ $carbonDate->format('l') }}</h3>
                        @if($isWeekend)
                            <span class="text-[10px] font-black uppercase tracking-widest text-amber-600 bg-amber-50 dark:bg-amber-900/20 px-2 py-0.5 rounded-lg">Weekend Peak</span>
                        @else
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Weekday Standard</span>
                        @endif
                    </div>
                </div>
                <div class="text-[10px] font-black uppercase tracking-widest text-slate-400">
                    {{ $prices->count() }} Variations Analyzed
                </div>
            </div>
            
            <div class="divide-y divide-slate-50 dark:divide-slate-700/50">
                @foreach($prices as $price)
                @php
                    $diff = $price->projected_price - $price->base_price;
                    $pct = $price->base_price > 0 ? round(($diff / $price->base_price) * 100, 1) : 0;
                @endphp
                <div class="px-10 py-8 hover:bg-slate-50/30 dark:hover:bg-slate-900/20 transition-all group/item">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h4 class="text-lg font-black text-slate-800 dark:text-white group-hover/item:text-indigo-600 transition-colors">
                                    {{ $price->roomVariant->room->name ?? 'Room' }}
                                </h4>
                                <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-700 rounded-lg text-[10px] font-bold text-slate-500 uppercase">{{ $price->roomVariant->name ?? 'Standard' }}</span>
                            </div>
                            
                            @if(!empty($price->rules_applied))
                            <div class="flex flex-wrap gap-2">
                                @foreach($price->rules_applied as $rule)
                                    <div class="flex items-center gap-1.5 px-3 py-1 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-700 rounded-xl shadow-sm">
                                        <i class="fa-solid fa-robot text-[10px] text-indigo-400"></i>
                                        <span class="text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-tight">{{ $rule['name'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        <div class="flex items-center gap-8">
                            <div class="text-right">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Base Rate</p>
                                <p class="text-lg font-bold text-slate-400 line-through tracking-tight">${{ number_format($price->base_price, 2) }}</p>
                            </div>
                            
                            <div class="flex flex-col items-end">
                                <p class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mb-1">AI Projection</p>
                                <div class="flex items-center gap-3">
                                    <span class="text-3xl font-black text-slate-800 dark:text-white tracking-tighter">${{ number_format($price->projected_price, 2) }}</span>
                                    @if($diff > 0)
                                        <div class="flex items-center gap-1 px-2 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-black">
                                            <i class="fa-solid fa-caret-up"></i> {{ $pct }}%
                                        </div>
                                    @elseif($diff < 0)
                                        <div class="flex items-center gap-1 px-2 py-1 bg-rose-50 text-rose-600 rounded-lg text-xs font-black">
                                            <i class="fa-solid fa-caret-down"></i> {{ abs($pct) }}%
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Visual Indicator Bar -->
                    <div class="mt-6 relative h-1.5 bg-slate-100 dark:bg-slate-900 rounded-full overflow-hidden">
                        <div class="absolute inset-y-0 left-0 bg-indigo-500 rounded-full shadow-[0_0_10px_rgba(99,102,241,0.5)] transition-all duration-1000" 
                             style="width: {{ min(100, ($price->projected_price / 500) * 100) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
