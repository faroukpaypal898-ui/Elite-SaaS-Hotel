@props(['allAmenities' => collect(), 'branches' => collect()])

<form action="{{ current_branch() ? route('branch.rooms.index', current_branch()->slug) : route('rooms.index') }}" method="GET" class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 sticky top-24" id="advanced-search-form">
    <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
        <h3 class="font-bold text-lg text-slate-800 heading-font">{{ __('frontend.filter_search') }}</h3>
        <a href="{{ current_branch() ? route('branch.rooms.index', current_branch()->slug) : route('rooms.index') }}" class="text-sm text-rose-500 hover:text-rose-700 font-medium">
            {{ __('frontend.clear') }}
        </a>
    </div>

    <!-- Dates -->
    <div class="mb-6">
        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('frontend.dates') }}</label>
        <div class="space-y-3">
            <div>
                <span class="text-xs text-slate-400">{{ __('frontend.check_in') }}</span>
                <input type="date" name="check_in" value="{{ request('check_in') }}" class="w-full bg-slate-50 border border-slate-200 focus:border-[var(--primary-color)] focus:ring-0 rounded p-2 text-sm text-slate-700">
            </div>
            <div>
                <span class="text-xs text-slate-400">{{ __('frontend.check_out') }}</span>
                <input type="date" name="check_out" value="{{ request('check_out') }}" class="w-full bg-slate-50 border border-slate-200 focus:border-[var(--primary-color)] focus:ring-0 rounded p-2 text-sm text-slate-700">
            </div>
        </div>
    </div>

    <!-- Branch Selector (if no active branch context) -->
    @if(!current_branch() && isset($branches) && $branches->count() > 0)
    <div class="mb-6">
        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('frontend.location') }}</label>
        <select name="branch_id" class="w-full bg-slate-50 border border-slate-200 focus:border-[var(--primary-color)] focus:ring-0 rounded p-2 text-sm text-slate-700">
            <option value="">{{ __('frontend.all_locations') }}</option>
            @foreach($branches as $b)
                <option value="{{ $b->id }}" {{ request('branch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
            @endforeach
        </select>
    </div>
    @endif

    <!-- Guests -->
    <div class="mb-6">
        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('frontend.guests') }}</label>
        <div class="flex gap-4">
            <div class="flex-1">
                <span class="text-xs text-slate-400">{{ __('frontend.adults') }}</span>
                <input type="number" name="adults" min="1" value="{{ request('adults', 1) }}" class="w-full bg-slate-50 border border-slate-200 focus:border-[var(--primary-color)] focus:ring-0 rounded p-2 text-sm text-slate-700 text-center">
            </div>
            <div class="flex-1">
                <span class="text-xs text-slate-400">{{ __('frontend.children') }}</span>
                <input type="number" name="children" min="0" value="{{ request('children', 0) }}" class="w-full bg-slate-50 border border-slate-200 focus:border-[var(--primary-color)] focus:ring-0 rounded p-2 text-sm text-slate-700 text-center">
            </div>
        </div>
    </div>

    <!-- Price Range -->
    <div class="mb-6 pb-6 border-b border-slate-100">
        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">{{ __('frontend.price_range') }}</label>
        <div class="flex items-center gap-2 mb-2">
            <input type="number" name="min_price" value="{{ request('min_price', 0) }}" placeholder="Min" class="w-full bg-slate-50 border border-slate-200 focus:border-[var(--primary-color)] focus:ring-0 rounded p-2 text-sm text-slate-700 text-center">
            <span class="text-slate-400">-</span>
            <input type="number" name="max_price" value="{{ request('max_price', 5000) }}" placeholder="Max" class="w-full bg-slate-50 border border-slate-200 focus:border-[var(--primary-color)] focus:ring-0 rounded p-2 text-sm text-slate-700 text-center">
        </div>
    </div>

    <!-- Amenities -->
    @if(isset($allAmenities) && $allAmenities->count() > 0)
    <div class="mb-8">
        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">{{ __('frontend.amenities') }}</label>
        <div class="space-y-2 max-h-48 overflow-y-auto custom-scrollbar pr-2">
            @foreach($allAmenities as $amenity)
            <label class="flex items-center gap-3 cursor-pointer group">
                <div class="relative flex items-center">
                    <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" 
                           {{ in_array($amenity->id, request('amenities', [])) ? 'checked' : '' }}
                           class="peer w-5 h-5 border-2 border-slate-300 rounded text-[var(--primary-color)] focus:ring-[var(--primary-color)] transition-colors cursor-pointer"
                           onchange="document.getElementById('advanced-search-form').submit()">
                </div>
                <div class="flex items-center gap-2 text-sm text-slate-600 group-hover:text-slate-900 transition-colors">
                    <i class="{{ $amenity->icon }} w-4 text-center opacity-70"></i>
                    <span>{{ $amenity->name }}</span>
                </div>
            </label>
            @endforeach
        </div>
    </div>
    @endif

    <button type="submit" class="w-full py-3 bg-[var(--primary-color)] text-white rounded font-bold uppercase tracking-widest text-xs hover:bg-slate-900 transition-colors">
        {{ __('frontend.apply_filters') }}
    </button>
</form>
