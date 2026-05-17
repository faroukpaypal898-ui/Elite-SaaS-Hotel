@extends('layouts.admin')

@section('title', __('customers.manage_customers'))
@section('page_title', __('customers.all_customers'))

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white uppercase tracking-wider">{{ __('customers.customer_directory') }}</h2>
        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">{{ __('customers.customer_directory_desc') }}</p>
    </div>
    
    @include('partials.search-bar', ['placeholder' => __('customers.search_placeholder')])
</div>

<div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm overflow-hidden border dark:border-slate-700 transition-colors">
    <table class="w-full text-left">
        <thead class="bg-slate-50 dark:bg-slate-900/50 border-b dark:border-slate-700 text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">
            <tr>
                <th class="p-4 font-semibold">{{ __('common.name') }}</th>
                <th class="p-4 font-semibold">{{ __('common.email') }}</th>
                <th class="p-4 font-semibold">{{ __('customers.joined_at') }}</th>
                <th class="p-4 font-semibold text-right">{{ __('common.actions') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y dark:divide-slate-700">
            @forelse($customers as $customer)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition border-b dark:border-slate-700">
                <td class="p-4 font-medium text-slate-800 dark:text-white">{{ $customer->name }}</td>
                <td class="p-4 text-slate-600 dark:text-slate-300 font-medium">{{ $customer->email }}</td>
                <td class="p-4 text-slate-500 dark:text-slate-400 text-sm">
                    {{ $customer->created_at->format('M d, Y') }}
                </td>
                <td class="p-4 text-right">
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('admin.customers.show', $customer->id) }}" class="p-1.5 text-slate-400 hover:text-indigo-600 transition" title="{{ __('customers.view_details') }}">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-12 text-center text-slate-400 italic">{{ __('customers.no_customers') }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t dark:border-slate-700">
        {{ $customers->appends(request()->query())->links() }}
    </div>
</div>
@endsection
