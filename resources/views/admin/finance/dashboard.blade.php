@extends('layouts.admin')

@section('title', __('finance.financial_insights'))
@section('page_title', __('finance.finance_dashboard'))

@section('content')
<!-- Filter Bar -->
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div>
        <h2 class="text-sm font-black text-slate-400 uppercase tracking-widest">{{ __('finance.overview_report') }}</h2>
    </div>

    @if(isset($branches) && $branches->count() > 1)
    <div class="flex items-center gap-3">
        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Filter Branch:</label>
        <form action="{{ route('admin.finance.dashboard') }}" method="GET" class="flex items-center">
            <select name="branch_id" onchange="this.form.submit()" class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2 text-xs font-bold outline-none focus:ring-2 focus:ring-indigo-500 transition-all dark:text-white">
                <option value="">All Branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
            </select>
        </form>
    </div>
    @endif
</div>

<!-- Financial Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-money-bill-wave text-xl"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ __('finance.gross_revenue') }}</p>
                <h4 class="text-2xl font-black text-slate-800 dark:text-white">{{ $baseCurrency }} {{ number_format($totalRevenue, 2) }}</h4>
            </div>
        </div>
        <div class="flex items-center text-[10px] font-bold text-emerald-500 bg-emerald-50 dark:bg-emerald-900/20 px-2 py-1 rounded w-fit uppercase">
            <i class="fas fa-arrow-up mr-1"></i> {{ __('finance.live_tracking') }}
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 bg-rose-100 dark:bg-rose-900/30 text-rose-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-receipt text-xl"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ __('finance.total_expenses') }}</p>
                <h4 class="text-2xl font-black text-slate-800 dark:text-white">{{ $baseCurrency }} {{ number_format($totalExpenses, 2) }}</h4>
            </div>
        </div>
        <div class="flex items-center text-[10px] font-bold text-rose-500 bg-rose-50 dark:bg-rose-900/20 px-2 py-1 rounded w-fit uppercase">
            <i class="fas fa-minus-circle mr-1"></i> {{ __('finance.multi_currency') }}
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-vault text-xl"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ __('finance.net_profit') }}</p>
                <h4 class="text-2xl font-black text-slate-800 dark:text-white">{{ $baseCurrency }} {{ number_format($profit, 2) }}</h4>
            </div>
        </div>
        <span class="text-xs text-slate-400 font-medium italic">{{ __('finance.calculated_in') }} {{ $baseCurrency }}</span>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 text-amber-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-xl"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ __('finance.profit_margin') }}</p>
                <h4 class="text-2xl font-black text-slate-800 dark:text-white">{{ number_format($profitMargin, 1) }}%</h4>
            </div>
        </div>
        <div class="w-full bg-slate-100 dark:bg-slate-700 h-1.5 rounded-full overflow-hidden">
            <div class="bg-amber-500 h-full transition-all duration-1000" style="width: {{ min(100, $profitMargin) }}%"></div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Visual Trends -->
    <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl border dark:border-slate-700 shadow-sm">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-6">{{ __('finance.revenue_vs_expenses') }}</h3>
        <div class="h-64 relative">
             <canvas id="financeChart"></canvas>
        </div>
    </div>

    <!-- Recent Expenses Table -->
    <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl border dark:border-slate-700 shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white">{{ __('finance.recent_transactions') }}</h3>
            <a href="{{ route('admin.finance.expenses.index') }}" class="text-xs font-black text-indigo-600 uppercase hover:underline">{{ __('common.view_all') }}</a>
        </div>
        <div class="space-y-4">
            @forelse($recentExpenses as $expense)
            <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition" onclick="window.location='{{ route('admin.finance.expenses.edit', $expense->id) }}'" style="cursor: pointer;">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-200 dark:bg-slate-800 flex items-center justify-center text-slate-500">
                        <i class="fas fa-receipt text-xs"></i>
                    </div>
                    <div>
                        <div class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">{{ $expense->category }}</div>
                        <div class="text-[10px] text-slate-500 font-bold">{{ $expense->expense_date->format('d M, Y') }}</div>
                    </div>
                </div>
                <div class="text-sm font-black text-rose-500">
                    -{{ $expense->currency_code }} {{ number_format($expense->amount, 2) }}
                </div>
            </div>
            @empty
            <div class="py-12 text-center text-slate-400 italic text-sm">{{ __('finance.no_expenses') }}</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('financeChart').getContext('2d');
    const chartData = {!! json_encode($chartData) !!};
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.map(d => d.label),
            datasets: [
                {
                    label: 'Revenue',
                    data: chartData.map(d => d.revenue),
                    backgroundColor: '#6366f1',
                    borderRadius: 8,
                    barThickness: 20,
                },
                {
                    label: 'Expenses',
                    data: chartData.map(d => d.expenses),
                    backgroundColor: '#fb7185',
                    borderRadius: 8,
                    barThickness: 20,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            family: 'Inter',
                            size: 11,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    padding: 12,
                    backgroundColor: '#1e293b',
                    titleFont: { size: 13, weight: 'bold' },
                    bodyFont: { size: 12 },
                    cornerRadius: 12,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                    ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                }
            }
        }
    });
</script>
@endpush
