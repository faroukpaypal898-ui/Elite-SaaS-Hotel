@props(['branches' => collect()])

<div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl p-6 -mt-16 relative z-30 mx-auto max-w-6xl w-[95%]">
    <form action="{{ current_branch() ? route('branch.rooms.index', current_branch()->slug) : route('rooms.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
        @if(!current_branch() && $branches->count() > 0)
            <div class="col-span-1">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.location_branch') }}</label>
                <select name="branch_id" class="w-full bg-slate-50 dark:bg-slate-700 border-none rounded-lg focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4 dark:text-white">
                    <option value="">{{ __('frontend.all_branches') }}</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="col-span-1 @if(!current_branch() && $branches->count() > 0) md:col-span-1 @else md:col-span-2 @endif">
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.check_in') }}</label>
            <input type="date" name="check_in" value="{{ request('check_in', now()->format('Y-m-d')) }}" class="w-full bg-slate-50 dark:bg-slate-700 border-none rounded-lg focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4 dark:text-white">
        </div>
        
        <div class="col-span-1 @if(!current_branch() && $branches->count() > 0) md:col-span-1 @else md:col-span-1 @endif">
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.check_out') }}</label>
            <input type="date" name="check_out" value="{{ request('check_out', now()->addDay()->format('Y-m-d')) }}" class="w-full bg-slate-50 dark:bg-slate-700 border-none rounded-lg focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4 dark:text-white">
        </div>
        
        <div class="col-span-1">
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.guests') }}</label>
            <select name="adults" class="w-full bg-slate-50 dark:bg-slate-700 border-none rounded-lg focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4 dark:text-white">
                <option value="1" {{ request('adults') == '1' ? 'selected' : '' }}>1 {{ __('frontend.adult') }}</option>
                <option value="2" {{ request('adults', '2') == '2' ? 'selected' : '' }}>2 {{ __('frontend.adults') }}</option>
                <option value="3" {{ request('adults') == '3' ? 'selected' : '' }}>3 {{ __('frontend.adults') }}</option>
                <option value="4" {{ request('adults') == '4' ? 'selected' : '' }}>4 {{ __('frontend.adults') }}</option>
            </select>
        </div>
        
        <div class="col-span-1">
            <button type="submit" class="w-full h-12 flex items-center justify-center gap-2 text-white font-semibold rounded-lg transition transform hover:-translate-y-1 hover:shadow-lg" style="background-color: var(--primary-color)">
                <span>{{ __('frontend.check_now') }}</span>
            </button>
        </div>
    </form>
</div>
