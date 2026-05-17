@extends('layouts.superadmin')
@section('title', 'Knowledge Base')
@section('page_title', 'Content Management')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
    <div class="flex flex-col md:flex-row md:items-center gap-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Knowledge Base</h1>
            <p class="text-sm text-slate-500">Manage help articles visible to all hotel tenants.</p>
        </div>
        
        @include('partials.search-bar', ['placeholder' => 'Search articles...'])
    </div>
    <a href="{{ route('superadmin.knowledge-base.create') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-200 dark:shadow-none flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> New Article
    </a>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Title</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Category</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Updated</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($articles as $article)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $article->title }}</div>
                        <div class="text-[10px] text-slate-400 font-mono">/{{ $article->slug }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 uppercase">{{ $article->category }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($article->is_published)
                            <span class="flex items-center gap-1.5 text-xs font-bold text-emerald-600"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Published</span>
                        @else
                            <span class="flex items-center gap-1.5 text-xs font-bold text-slate-400"><span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Draft</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">{{ $article->updated_at->diffForHumans() }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('superadmin.knowledge-base.edit', $article) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-indigo-600 dark:bg-slate-700 dark:hover:bg-indigo-600 text-slate-600 hover:text-white dark:text-slate-300 transition-all rounded-lg text-[10px] font-black uppercase tracking-widest">Edit</a>
                            <form action="{{ route('superadmin.knowledge-base.destroy', $article) }}" method="POST" onsubmit="return confirm('Delete this article?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 bg-slate-100 hover:bg-rose-600 dark:bg-slate-700 dark:hover:bg-rose-600 text-slate-600 hover:text-white dark:text-slate-300 transition-all rounded-lg text-[10px] font-black uppercase tracking-widest">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-20 text-center text-slate-400 italic">No articles yet. Create your first knowledge base article.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($articles->hasPages())
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700">{{ $articles->links() }}</div>
    @endif
</div>
@endsection
