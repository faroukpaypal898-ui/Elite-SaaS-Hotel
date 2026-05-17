@extends('layouts.admin')

@section('title', __('support.platform_support'))
@section('page_title', __('support.help_support'))

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('support.support_center') }}</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('support.support_desc') }}</p>
    </div>
    <a href="{{ route('admin.support.create') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-200 dark:shadow-none flex items-center gap-2">
        <i class="fa-solid fa-plus"></i>
        {{ __('support.open_new_ticket') }}
    </a>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('support.ticket_no') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('support.subject') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('support.category') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('support.priority') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('support.status') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('support.last_update') }}</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">{{ __('common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($tickets as $ticket)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4">
                        <span class="text-xs font-mono font-bold text-indigo-600 uppercase">{{ $ticket->ticket_number }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $ticket->subject }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-semibold text-slate-500 capitalize">{{ $ticket->category }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @php $pColors = ['low' => 'slate', 'medium' => 'amber', 'high' => 'rose']; $pColor = $pColors[$ticket->priority] ?? 'slate'; @endphp
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-{{ $pColor }}-50 dark:bg-{{ $pColor }}-900/20 text-{{ $pColor }}-600 dark:text-{{ $pColor }}-400 uppercase">
                            {{ __('support.' . $ticket->priority) ?? $ticket->priority }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @php $sColors = ['open' => 'emerald', 'pending' => 'amber', 'closed' => 'slate']; $sColor = $sColors[$ticket->status] ?? 'slate'; @endphp
                        <span class="flex items-center gap-1.5 text-xs font-bold text-{{ $sColor }}-600 dark:text-{{ $sColor }}-400 capitalize">
                            <span class="w-1.5 h-1.5 rounded-full bg-{{ $sColor }}-500 animate-pulse"></span>
                            {{ __('support.' . $ticket->status) ?? $ticket->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ $ticket->updated_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.support.show', $ticket) }}" class="text-indigo-600 hover:text-indigo-800 font-bold text-xs uppercase tracking-widest">
                            {{ __('support.view_ticket') }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-slate-50 dark:bg-slate-700 rounded-full flex items-center justify-center text-slate-300">
                                <i class="fa-solid fa-envelope-open text-2xl"></i>
                            </div>
                            <p class="text-slate-400 font-medium">{{ __('support.no_tickets') }}</p>
                            <a href="{{ route('admin.support.create') }}" class="text-indigo-600 font-bold text-sm">{{ __('support.open_first_ticket') }}</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tickets->hasPages())
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700">
        {{ $tickets->links() }}
    </div>
    @endif
</div>
@endsection
