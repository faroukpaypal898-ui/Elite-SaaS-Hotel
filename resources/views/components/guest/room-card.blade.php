@props(['room'])

<div class="group bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-slate-100 dark:border-slate-700">
    <div class="relative overflow-hidden aspect-[4/3]">
        <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" alt="{{ $room->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        
        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur dark:bg-slate-900/90 px-3 py-1 rounded-full text-xs font-bold text-[var(--primary-color)] shadow">
            {{ __('frontend.from') }} 
            {{ branch_or_hotel('currency', 'USD') }} 
            {{ number_format($room->variants->min('price') ?? 0, 2) }}
        </div>
        
        <!-- Overlay on hover -->
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
            @php
                $route = current_branch() ? route('branch.rooms.show', ['branch' => current_branch()->slug, 'room' => $room->slug]) : route('rooms.show', $room);
            @endphp
            <a href="{{ $route }}" class="bg-[var(--primary-color)] text-white px-6 py-2 rounded-full font-medium transform translate-y-4 group-hover:translate-y-0 transition-all duration-300">
                {{ __('frontend.view_details') }}
            </a>
        </div>
    </div>
    
    <div class="p-6">
        <h3 class="text-xl font-bold mb-2 text-slate-800 dark:text-white" style="font-family: var(--font-heading, inherit);">
            <a href="{{ isset($route) ? $route : '#' }}" class="hover:text-[var(--primary-color)] transition-colors">
                {{ $room->name }}
            </a>
        </h3>
        
        <p class="text-slate-500 dark:text-slate-400 text-sm mb-4 line-clamp-2">
            {{ strip_tags($room->description) }}
        </p>
        
        <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700 pt-4">
            <div class="flex gap-4 text-slate-400 text-sm">
                <span><i class="fa-solid fa-user-group mr-1"></i> {{ $room->variants->max('capacity_adults') ?? 2 }}</span>
                <span><i class="fa-solid fa-maximize mr-1"></i> {{ $room->size ?? 30 }} m²</span>
            </div>
            
            <a href="{{ isset($route) ? $route : '#' }}" class="text-[var(--primary-color)] font-medium text-sm hover:underline flex items-center gap-1">
                {{ __('frontend.book_now') }} <i class="fa-solid fa-arrow-right rtl:rotate-180"></i>
            </a>
        </div>
    </div>
</div>
