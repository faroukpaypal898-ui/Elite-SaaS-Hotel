@props(['amenities' => []])

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @forelse($amenities as $amenity)
        <div class="flex items-center gap-3 p-4 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 hover:bg-white dark:hover:bg-slate-800 transition-colors shadow-sm">
            <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[var(--primary-color)]/10 text-[var(--primary-color)]">
                <i class="{{ $amenity->icon ?? 'fa-solid fa-check' }} text-lg"></i>
            </div>
            <div>
                <span class="block text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $amenity->name }}</span>
            </div>
        </div>
    @empty
        <div class="col-span-full text-slate-500 text-sm py-4">
            {{ __('frontend.no_amenities') }}
        </div>
    @endforelse
</div>
