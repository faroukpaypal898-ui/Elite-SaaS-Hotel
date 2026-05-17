@extends('layouts.admin')
@section('title', $article->title)
@section('page_title', __('knowledge.help_center'))

@section('content')
<div class="max-w-3xl">
    {{-- Back --}}
    <a href="{{ route('admin.help-center.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white flex items-center gap-2 group transition mb-6">
        <i class="fa-solid fa-arrow-left rtl:rotate-180 transition-transform"></i>
        {{ __('knowledge.back_to_help') }}
    </a>

    {{-- Article Card --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        {{-- Header --}}
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-700/20">
            <div class="flex items-center gap-2 mb-3">
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 uppercase">
                    {{ __('knowledge.' . $article->category) ?? ucfirst(str_replace('-', ' ', $article->category)) }}
                </span>
                <span class="text-[10px] text-slate-400 font-medium">{{ __('knowledge.last_updated', ['date' => $article->updated_at->diffForHumans()]) }}</span>
            </div>
            <h1 class="text-xl font-black text-slate-800 dark:text-white leading-snug">{{ $article->title }}</h1>
        </div>

        {{-- Content --}}
        <div class="p-6 md:p-8">
            <div class="prose prose-slate dark:prose-invert max-w-none text-sm leading-relaxed text-slate-700 dark:text-slate-300 whitespace-pre-wrap">{{ $article->content }}</div>
        </div>

        {{-- Footer --}}
        <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between">
            <p class="text-xs text-slate-400">{{ __('knowledge.helpful_question') }}</p>
            <a href="{{ route('admin.support.create') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                {{ __('knowledge.open_ticket_arrow') }}
            </a>
        </div>
    </div>
</div>
@endsection
