@extends('layouts.admin')

@section('title', __('upsells.upsell_options'))
@section('page_title', __('upsells.upsell_options'))

@section('content')
<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
    <div class="flex items-center justify-between p-6 border-b border-slate-100 dark:border-slate-700">
        <div class="flex flex-col md:flex-row md:items-center gap-6">
            <div>
                <h3 class="text-base font-bold text-slate-800 dark:text-white">{{ __('upsells.active_upsells') }}</h3>
                <p class="text-xs text-slate-400 mt-0.5">{{ __('upsells.upsells_desc') }}</p>
            </div>
            
            @include('partials.search-bar', ['placeholder' => __('upsells.search_services')])
        </div>
        <a href="{{ route('admin.upsells.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition font-semibold text-sm">
            <i class="fa-solid fa-plus mr-1"></i> {{ __('upsells.add_service') }}
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-400 text-left rtl:text-right">{{ __('upsells.service_name') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-400 text-left rtl:text-right">{{ __('upsells.category') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-400 text-left rtl:text-right">{{ __('upsells.price') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-400 text-left rtl:text-right">{{ __('common.status') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-400 text-right rtl:text-left">{{ __('common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                @forelse($upsells as $upsell)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid {{ $upsell->icon ?? 'fa-gift' }}"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-slate-800 dark:text-white truncate">{{ $upsell->name }}</div>
                                <div class="text-xs text-slate-400 truncate max-w-[200px]">{{ Str::limit($upsell->description, 50) }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-semibold capitalize text-slate-600 dark:text-slate-300">
                        {{ __('upsells.' . $upsell->category) ?? $upsell->category }}
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-slate-800 dark:text-white">
                        ${{ number_format($upsell->price, 2) }}
                    </td>
                    <td class="px-6 py-4">
                        @if($upsell->is_active)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400">{{ __('common.active') }}</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400">{{ __('common.inactive') }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right rtl:text-left">
                        <div class="flex justify-end rtl:justify-start gap-2">
                            <a href="{{ route('admin.upsells.edit', $upsell) }}" class="w-8 h-8 rounded bg-slate-50 dark:bg-slate-700 text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 flex items-center justify-center transition" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.upsells.destroy', $upsell) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ __('upsells.delete_confirm') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded bg-rose-50 dark:bg-rose-900/20 text-rose-500 hover:bg-rose-500 hover:text-white flex items-center justify-center transition" title="Delete">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400 text-sm">{{ __('upsells.no_upsells') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($upsells->hasPages())
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700">
        {{ $upsells->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
