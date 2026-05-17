@extends('layouts.admin')

@section('title', 'Suppliers')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-black text-slate-800 dark:text-white">Suppliers</h3>
        <p class="text-slate-500 text-sm">Manage your vendors and contact details</p>
    </div>
    <a href="{{ route('admin.inventory.suppliers.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition">
        <i class="fa-solid fa-plus mr-2"></i> Add Supplier
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($suppliers as $supplier)
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 flex flex-col">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600">
                <i class="fa-solid fa-truck-field text-xl"></i>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.inventory.suppliers.edit', $supplier) }}" class="text-slate-400 hover:text-indigo-600 transition">
                    <i class="fa-solid fa-pen text-sm"></i>
                </a>
            </div>
        </div>
        <h4 class="text-lg font-black text-slate-800 dark:text-white mb-1">{{ $supplier->name }}</h4>
        <p class="text-xs text-slate-500 mb-6 flex items-center">
            <i class="fa-solid fa-user-tie mr-2"></i> {{ $supplier->contact_person ?? 'No contact person' }}
        </p>
        
        <div class="space-y-3 mt-auto">
            <div class="flex items-center text-sm text-slate-600 dark:text-slate-400">
                <i class="fa-solid fa-phone w-6 text-indigo-500"></i>
                {{ $supplier->phone ?? 'N/A' }}
            </div>
            <div class="flex items-center text-sm text-slate-600 dark:text-slate-400">
                <i class="fa-solid fa-envelope w-6 text-indigo-500"></i>
                {{ $supplier->email ?? 'N/A' }}
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($suppliers->isEmpty())
<div class="text-center py-20 bg-white dark:bg-slate-800 rounded-3xl border-2 border-dashed border-slate-200 dark:border-slate-700">
    <i class="fa-solid fa-truck-ramp-box text-4xl text-slate-200 mb-4"></i>
    <p class="text-slate-500 font-bold">No suppliers registered yet.</p>
</div>
@endif
@endsection
