@extends('layouts.admin')

@section('title', __('finance.create_new_account'))

@section('content')
<div class="p-6" x-data="{ 
    entries: [
        { account_id: '', direction: 'debit', amount: 0 },
        { account_id: '', direction: 'credit', amount: 0 }
    ],
    get totalDebits() {
        return this.entries.filter(e => {{ __('e.direction === \'debit\').reduce((sum, e) => sum + parseFloat(e.amount || 0), 0);
    },
    get totalCredits() {
        return this.entries.filter(e => e.direction === \'credit\').reduce((sum, e) => sum + parseFloat(e.amount || 0), 0);
    },
    get isBalanced() {
        return Math.abs(this.totalDebits - this.totalCredits)') }} < 0.01 && this.totalDebits > 0;
    }
}">
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.finance.journal') }}" class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-indigo-500 transition shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('finance.create_new_account') }}</h1>
            <p class="text-slate-500 dark:text-slate-400">{{ __('finance.accounting_center_desc') }}</p>
        </div>
    </div>

    @if($errors->any())
    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.finance.journal.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.transaction_date') }}</label>
                <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg p-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.memo') }}</label>
                <input type="text" name="description" required placeholder="{{ __('e.g. Monthly maintenance fee') }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg p-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                        <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('finance.account') }}</th>
                        <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('finance.account_type') }}</th>
                        <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('finance.expense_amount') }}</th>
                        <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500 text-right">{{ __('finance.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    <template x-for="(entry, index) in entries" :key="index">
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/20 transition">
                            <td class="p-4">
                                <select :name="`entries[${index}][account_id]`" x-model="entry.account_id" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg p-2 text-sm text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <option value="">{{ __('finance.select_account') }}</option>
                                    @foreach($accounts as $account)
                                        <option value="{{ $account->id }}">{{ $account->code }} - {{ $account->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="p-4">
                                <select :name="`entries[${index}][direction]`" x-model="entry.direction" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg p-2 text-sm text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <option value="debit">{{ __('finance.debit') }}</option>
                                    <option value="credit">{{ __('finance.credit') }}</option>
                                </select>
                            </td>
                            <td class="p-4">
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-slate-400 text-sm">$</span>
                                    <input type="number" step="0.01" :name="`entries[${index}][amount]`" x-model="entry.amount" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg p-2 pl-7 text-sm text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none text-right" placeholder="0.00">
                                </div>
                            </td>
                            <td class="p-4 text-right">
                                <button type="button" @click="entries.splice(index, 1)" class="p-2 text-slate-400 hover:text-rose-500 transition" x-show="entries.length > 2">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-900/50">
                        <td colspan="4" class="p-4">
                            <button type="button" @click="entries.push({ account_id: '', direction: 'debit', amount: 0 })" class="text-indigo-600 hover:text-indigo-700 font-bold text-sm transition">
                                <i class="fa-solid fa-plus mr-2"></i> {{ __('finance.add_line') }}
                            </button>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center bg-indigo-50 dark:bg-indigo-900/20 p-6 rounded-2xl border border-indigo-100 dark:border-indigo-900/30 gap-6">
            <div class="flex gap-8">
                <div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.total_debit') }}</div>
                    <div class="text-xl font-bold text-slate-800 dark:text-white" x-text="'$ ' + totalDebits.toFixed(2)"></div>
                </div>
                <div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.total_credit') }}</div>
                    <div class="text-xl font-bold text-slate-800 dark:text-white" x-text="'$ ' + totalCredits.toFixed(2)"></div>
                </div>
                <div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.status') }}</div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full" :class="isBalanced ? 'bg-emerald-500' : 'bg-rose-500'"></span>
                        <span class="text-sm font-bold" :class="isBalanced ? 'text-emerald-600' : 'text-rose-600'" x-text="isBalanced ? '{{ __('finance.in_balance') }}' : '{{ __('finance.out_of_balance') }}'"></span>
                    </div>
                </div>
            </div>
            
            <button type="submit" :disabled="!isBalanced" class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold px-8 py-3 rounded-xl transition shadow-lg shadow-indigo-500/20">
                {{ __('finance.post_transaction') }}
            </button>
        </div>
    </form>
</div>
@endsection
