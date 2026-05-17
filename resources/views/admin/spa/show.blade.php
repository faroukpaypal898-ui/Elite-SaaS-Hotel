@extends('layouts.admin')

@section('title', 'Request Details - Spa & Wellness')
@section('page_title', 'Request Details')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('admin.spa.index') }}" class="text-slate-500 hover:text-primary transition font-semibold flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Spa & Wellness
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 flex justify-between items-start">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <h2 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $spa->title }}</h2>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-{{ $spa->priorityBadgeColor() }}-100 text-{{ $spa->priorityBadgeColor() }}-700 dark:bg-{{ $spa->priorityBadgeColor() }}-900/30 dark:text-{{ $spa->priorityBadgeColor() }}-400">
                        {{ $spa->priority }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Requested by <span class="font-semibold">{{ $spa->requester->name ?? 'System' }}</span> on {{ $spa->created_at->format('M d, Y h:i A') }}
                </p>
            </div>
            
            <div class="text-right">
                <span class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider bg-{{ $spa->statusBadgeColor() }}-100 text-{{ $spa->statusBadgeColor() }}-700 dark:bg-{{ $spa->statusBadgeColor() }}-900/30 dark:text-{{ $spa->statusBadgeColor() }}-400 border border-{{ $spa->statusBadgeColor() }}-200 dark:border-{{ $spa->statusBadgeColor() }}-800">
                    {{ str_replace('_', ' ', $spa->status) }}
                </span>
            </div>
        </div>

        <!-- Body -->
        <div class="p-6">
            <div class="prose dark:prose-invert max-w-none">
                <p class="text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ $spa->description ?? 'No description provided.' }}</p>
            </div>
        </div>

        <!-- Update Form -->
        <div class="p-6 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
            <h4 class="text-sm font-bold text-slate-800 dark:text-white mb-4 uppercase tracking-wider">Update Status</h4>
            <form action="{{ route('admin.spa.update-status', $spa->id) }}" method="POST" class="flex items-center gap-4">
                @csrf
                @method('PATCH')
                
                <select name="status" class="rounded-lg border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-primary focus:border-primary">
                    <option value="open" {{ $spa->status == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ $spa->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ $spa->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ $spa->status == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-semibold">
                    Update
                </button>
            </form>
        </div>
    </div>
</div>
@endsection