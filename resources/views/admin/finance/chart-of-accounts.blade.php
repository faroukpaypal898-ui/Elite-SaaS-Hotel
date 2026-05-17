@extends('layouts.admin')

@section('title', 'Chart of Accounts - Finance')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('nav.chart_of_accounts') }}</h1>
            <p class="text-slate-500 dark:text-slate-400">{{ __('finance.accounting_center_desc') }}</p>
        </div>
        <div class="flex gap-2">
            <button onclick="document.getElementById('addAccountModal').showModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-bold transition">
                <i class="fa-solid fa-plus mr-2"></i> {{ __('finance.add_account') }}
            </button>
        </div>
    </div>

    <!-- Add Account Modal -->
    <dialog id="addAccountModal" class="rounded-2xl p-0 backdrop:bg-slate-900/50 w-full max-w-md bg-white dark:bg-slate-800 border-none shadow-2xl">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-slate-800 dark:text-white">{{ __('finance.create_new_account') }}</h3>
                <button onclick="document.getElementById('addAccountModal').close()" class="text-slate-400 hover:text-rose-500 transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form action="{{ route('admin.finance.chart-of-accounts.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.account_code') }}</label>
                    <input type="text" name="code" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg p-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="{{ __('e.g. 1020') }}">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.account_name') }}</label>
                    <input type="text" name="name" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg p-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="{{ __('e.g. Petty Cash') }}">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.account_type') }}</label>
                    <select name="type" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg p-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="asset">{{ __('finance.asset') }}</option>
                        <option value="liability">{{ __('finance.liability') }}</option>
                        <option value="equity">{{ __('finance.equity') }}</option>
                        <option value="income">{{ __('finance.income') }}</option>
                        <option value="expense">{{ __('finance.expense') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.expense_description') }}</label>
                    <textarea name="description" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg p-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none" rows="2"></textarea>
                </div>
                
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-indigo-500/20">
                    {{ __('finance.create_account') }}
                </button>
            </form>
        </div>
    </dialog>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
        @php
            $types = [
                'asset' => ['color' => 'emerald', 'icon' => 'fa-vault'],
                'liability' => ['color' => 'rose', 'icon' => 'fa-file-invoice-dollar'],
                'equity' => ['color' => 'amber', 'icon' => 'fa-scale-balanced'],
                'income' => ['color' => 'indigo', 'icon' => 'fa-hand-holding-dollar'],
                'expense' => ['color' => 'orange', 'icon' => 'fa-money-bill-transfer'],
            ];
        @endphp

        @foreach($types as $type => $meta)
            @php
                $typeTotal = $accounts->where('type', $type)->sum('balance');
            @endphp
            <div class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-8 h-8 rounded-lg bg-{{ $meta['color'] }}-100 dark:bg-{{ $meta['color'] }}-900/30 flex items-center justify-center text-{{ $meta['color'] }}-600">
                        <i class="fa-solid {{ $meta['icon'] }}"></i>
                    </div>
                    <span class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('finance.' . $type) }}</span>
                </div>
                <div class="text-xl font-bold text-slate-800 dark:text-white">
                    {{ branch_or_hotel('currency', 'USD {{ number_format($typeTotal, 2) }}
                </div>
            </div>
        @endforeach') }}
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/50 border-bottom border-slate-200 dark:border-slate-700">
                    <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-500">{{ __('finance.account_code') }}</th>
                    <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-500">{{ __('finance.account_name') }}</th>
                    <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-500">{{ __('finance.account_type') }}</th>
                    <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-500 text-right">{{ __('finance.ledger_balance') }}</th>
                    <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-500 text-center">{{ __('finance.status') }}</th>
                    <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-500 text-right">{{ __('finance.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @foreach($accounts as $account)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/20 transition">
                    <td class="p-4 font-mono text-sm font-bold">
                        <a href="{{ route('admin.finance.ledger', $account) }}" class="text-indigo-500 hover:text-indigo-700 transition">
                            {{ $account->code }}
                        </a>
                    </td>
                    <td class="p-4">
                        <a href="{{ route('admin.finance.ledger', $account) }}" class="group">
                            <div class="font-bold text-slate-800 dark:text-white group-hover:text-indigo-500 transition">
                                {{ __('finance.' . Str::slug($account->name, '_')) !== 'finance.' . Str::slug($account->name, '_') ? __('finance.' . Str::slug($account->name, '_')) : $account->name }}
                            </div>
                            <div class="text-xs text-slate-500">{{ $account->description }}</div>
                        </a>
                    </td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-[10px] font-black uppercase tracking-tighter 
                            {{ match($account->type) {
                                'asset' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'liability' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                                'income' => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400',
                                'expense' => 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400',
                                default => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300'
                            } }}">
                            {{ __('finance.' . $account->type) ?? $account->type }}
                        </span>
                    </td>
                    <td class="p-4 text-right font-bold {{ $account->balance < 0 ? 'text-rose-500' : 'text-slate-800 dark:text-white' }}">
                        {{ branch_or_hotel('currency', 'USD {{ number_format($account->balance, 2) }}
                    </td>
                    <td class="p-4 text-center">
                        @if($account->is_active)
                            <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block" title="Active"></span>
                        @else
                            <span class="w-2 h-2 rounded-full bg-slate-300 inline-block" title="Inactive"></span>
                        @endif
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.finance.ledger', $account) }}" class="p-2 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 text-indigo-500 rounded-lg transition" title="View Ledger">
                                <i class="fa-solid fa-book"></i>
                            </a>
                            <button class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-400 rounded-lg transition">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach') }}
            </tbody>
        </table>
    </div>
</div>
@endsection
