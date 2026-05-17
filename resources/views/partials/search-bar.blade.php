<form action="{{ $url ?? url()->current() }}" method="GET" class="relative max-w-sm">
    <div class="relative group">
        <div class="absolute inset-y-0 ltr:left-0 rtl:right-0 flex items-center ltr:pl-3 rtl:pr-3 pointer-events-none">
            <i class="fa-solid fa-magnifying-glass text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
        </div>
        <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}"
            class="block w-full ltr:pl-10 rtl:pr-10 py-2.5 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 dark:bg-slate-900/50 dark:border-slate-700 dark:text-white dark:focus:ring-indigo-500/10 transition-all outline-none" 
            placeholder="{{ $placeholder ?? 'Search records...' }}"
            autocomplete="off"
        >
        @if(request('search'))
            <a href="{{ $url ?? url()->current() }}" class="absolute inset-y-0 ltr:right-0 rtl:left-0 flex items-center ltr:pr-3 rtl:pl-3 group">
                <i class="fa-solid fa-circle-xmark text-slate-300 group-hover:text-slate-500 transition-colors"></i>
            </a>
        @endif
    </div>
</form>
