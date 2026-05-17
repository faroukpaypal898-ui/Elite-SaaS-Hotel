@extends('layouts.admin')
@section('title', __('knowledge.help_center'))
@section('page_title', __('knowledge.help_center'))

@section('content')
{{-- Header --}}
<div class="mb-8">
    <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('knowledge.help_center') }}</h1>
    <p class="text-sm text-slate-600 dark:text-slate-300 mt-2 max-w-2xl leading-relaxed">{{ __('knowledge.help_center_desc') }}</p>
</div>

@if($articles->isEmpty())
{{-- Empty State --}}
<div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-20 text-center">
    <div class="w-20 h-20 bg-indigo-50 dark:bg-indigo-900/20 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fa-solid fa-book-open text-indigo-500 text-3xl"></i>
    </div>
    <h3 class="font-black text-slate-800 dark:text-slate-100 text-xl">{{ __('knowledge.no_articles') }}</h3>
    <p class="text-slate-500 dark:text-slate-400 text-sm mt-3">{{ __('knowledge.no_articles_desc') }}</p>
</div>
@else

{{-- Category Groups --}}
@foreach($articles as $category => $categoryArticles)
<div class="mb-10">
    <div class="flex items-center gap-4 mb-5">
        <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-200 dark:shadow-none">
            @php
            $icons = ['general'=>'fa-circle-info','getting-started'=>'fa-flag','billing'=>'fa-file-invoice-dollar','rooms'=>'fa-bed','bookings'=>'fa-calendar-check','settings'=>'fa-gear','guest-info'=>'fa-id-card'];
            $icon = $icons[$category] ?? 'fa-book';
            @endphp
            <i class="fa-solid {{ $icon }} text-sm"></i>
        </div>
        <h2 class="text-sm font-black uppercase tracking-[0.2em] text-slate-700 dark:text-slate-200">{{ __('knowledge.' . $category) ?? ucfirst(str_replace('-', ' ', $category)) }}</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($categoryArticles as $article)
        <a href="{{ route('admin.help-center.show', $article) }}" class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm p-6 hover:border-indigo-400 dark:hover:border-indigo-500 hover:shadow-xl transition-all duration-300 group">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-2xl bg-slate-50 dark:bg-slate-700 flex items-center justify-center flex-shrink-0 group-hover:bg-indigo-50 dark:group-hover:bg-indigo-900/30 transition-colors">
                    <i class="fa-solid fa-file-lines text-slate-400 group-hover:text-indigo-600 text-sm transition-colors"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-black text-slate-800 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors leading-tight">{{ $article->title }}</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2 font-bold">{{ $article->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endforeach
@endif

{{-- Footer CTA --}}
<div class="mt-12 bg-indigo-50 dark:bg-indigo-900/10 rounded-[2.5rem] border border-indigo-100 dark:border-indigo-800/30 p-10 flex flex-col md:flex-row items-center gap-8 text-center md:text-left rtl:md:text-right">
    <div class="w-20 h-20 bg-white dark:bg-slate-800 rounded-3xl flex items-center justify-center flex-shrink-0 shadow-xl shadow-indigo-100 dark:shadow-none">
        <i class="fa-solid fa-headset text-3xl text-indigo-600"></i>
    </div>
    <div class="flex-1">
        <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('knowledge.still_need_help') }}</h3>
        <p class="text-sm text-slate-600 dark:text-slate-400 mt-2 max-w-xl">{{ __('knowledge.help_footer_desc') }}</p>
        <div class="mt-6">
            <a href="{{ route('admin.support.create') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-indigo-600 hover:bg-black text-white text-xs font-black rounded-2xl transition-all shadow-lg hover:scale-105 active:scale-95 uppercase tracking-widest">
                <i class="fa-solid fa-plus"></i> {{ __('knowledge.open_ticket') }}
            </a>
        </div>
    </div>
</div>
@endsection
