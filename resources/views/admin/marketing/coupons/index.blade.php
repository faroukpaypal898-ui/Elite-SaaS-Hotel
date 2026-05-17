@extends('layouts.admin')

@section('title', __('marketing.promo_codes'))
@section('page_title', __('marketing.manage_coupons'))

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
    <div class="flex flex-col md:flex-row md:items-center gap-6">
        <div>
            <h2 class="text-2xl font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ __('marketing.active_offers') }}</h2>
            <p class="text-slate-500 text-sm font-medium mt-1">{{ __('marketing.marketing_desc') }}</p>
        </div>
        
        @include('partials.search-bar', ['placeholder' => __('marketing.search_coupons')])
    </div>
    
    <a href="{{ route('admin.marketing.coupons.create') }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-indigo-200 dark:shadow-none transition-all flex items-center gap-2">
        <i class="fas fa-plus"></i> {{ __('marketing.create_coupon') }}
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($coupons as $coupon)
    <div class="bg-white dark:bg-slate-800 rounded-3xl border dark:border-slate-700 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
        <div class="p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="px-3 py-1 bg-amber-100 dark:bg-amber-900/30 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-widest">
                    {{ $coupon->type === 'percentage' ? $coupon->value . '%' : '$' . $coupon->value }} {{ __('marketing.off') }}
                </div>
                <form action="{{ route('admin.marketing.coupons.toggle', $coupon) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-10 h-10 rounded-xl flex items-center justify-center transition-colors {{ $coupon->is_active ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' : 'bg-slate-100 text-slate-400 hover:bg-slate-200' }}">
                        <i class="fas fa-power-off"></i>
                    </button>
                </form>
            </div>
            
            <h3 class="text-xl font-black text-slate-800 dark:text-white mb-1 group-hover:text-indigo-600 transition">{{ $coupon->code }}</h3>
            <p class="text-xs text-slate-500 font-medium mb-4">{{ __('marketing.min_spend') }}: ${{ number_format($coupon->min_purchase, 2) }}</p>
            
            <div class="space-y-2 mb-6">
                <div class="flex items-center gap-2 text-[11px] font-bold text-slate-400">
                    <i class="fas fa-users-viewfinder w-4"></i>
                    <span>{{ __('marketing.used') }} {{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }} {{ __('marketing.times') }}</span>
                </div>
                <div class="flex items-center gap-2 text-[11px] font-bold {{ $coupon->expires_at && $coupon->expires_at->isPast() ? 'text-rose-500' : 'text-slate-400' }}">
                    <i class="fas fa-clock w-4"></i>
                    <span>{{ __('marketing.exp') }}: {{ $coupon->expires_at ? $coupon->expires_at->format('d M, Y') : __('marketing.never') }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-4 border-t dark:border-slate-700">
                <form action="{{ route('admin.marketing.coupons.destroy', $coupon) }}" method="POST" class="flex-1" onsubmit="return confirm('{{ __('marketing.delete_confirm') }}')">
                    @csrf
                    @method('DELETE')
                    <button class="w-full py-2 text-[10px] font-black uppercase text-slate-400 hover:text-rose-500 transition tracking-widest">{{ __('common.remove') }}</button>
                </form>
            </div>
        </div>
        
        <div class="h-1.5 w-full bg-slate-100 dark:bg-slate-700">
            <div class="h-full bg-indigo-500 transition-all duration-500" style="width: {{ $coupon->usage_limit ? ($coupon->used_count / $coupon->usage_limit) * 100 : 0 }}%"></div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-20 text-center bg-white dark:bg-slate-800 rounded-3xl border border-dashed border-slate-300 dark:border-slate-700">
        <div class="w-16 h-16 bg-slate-100 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
            <i class="fas fa-ticket-alt text-2xl"></i>
        </div>
        <h4 class="text-lg font-bold text-slate-800 dark:text-white">{{ __('marketing.no_coupons') }}</h4>
        <p class="text-slate-500 text-sm">{{ __('marketing.start_campaign') }}</p>
    </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $coupons->appends(request()->query())->links() }}
</div>
@endsection
