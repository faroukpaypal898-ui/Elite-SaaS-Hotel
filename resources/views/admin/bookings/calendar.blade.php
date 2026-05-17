@extends('layouts.admin')

@section('title', __('nav.booking_calendar'))
@section('page_title', __('nav.booking_calendar'))

@push('styles')
<style>
    /* Ultra Premium Timeline CSS */
    .timeline-wrapper {
        border-radius: 1rem;
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: 1px solid rgba(226, 232, 240, 0.8);
        background: white;
    }
    .dark .timeline-wrapper {
        border-color: rgba(51, 65, 85, 0.8);
        background: #0f172a;
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.5);
    }
    .timeline-container {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 75vh;
        scrollbar-width: thin;
        scrollbar-color: #94a3b8 transparent;
    }
    .timeline-grid {
        display: grid;
        grid-template-columns: 280px repeat({{ $endDate->day }}, minmax(45px, 1fr));
        position: relative;
    }
    
    /* Sticky Header - Dates */
    .date-header {
        position: sticky;
        top: 0;
        z-index: 40;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        border-right: 1px dashed rgba(226, 232, 240, 0.5);
        text-align: center;
        padding: 12px 4px;
        transition: all 0.3s ease;
    }
    .dark .date-header {
        background: rgba(15, 23, 42, 0.95);
        border-bottom-color: rgba(51, 65, 85, 0.8);
        border-right-color: rgba(51, 65, 85, 0.3);
    }
    
    /* Sticky Left Column - Rooms */
    .room-header-corner {
        position: sticky;
        left: 0;
        top: 0;
        z-index: 50;
        background: #f8fafc;
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        border-right: 1px solid rgba(226, 232, 240, 0.8);
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .dark .room-header-corner {
        background: #1e293b;
        border-color: rgba(51, 65, 85, 0.8);
    }
    .room-label {
        position: sticky;
        left: 0;
        z-index: 30;
        background: white;
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        border-right: 1px solid rgba(226, 232, 240, 0.8);
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 4px 0 15px -3px rgba(0,0,0,0.03);
    }
    .dark .room-label {
        background: #1e293b;
        border-color: rgba(51, 65, 85, 0.8);
        box-shadow: 4px 0 15px -3px rgba(0,0,0,0.3);
    }

    /* Grid Cells */
    .grid-cell {
        border-right: 1px dashed rgba(226, 232, 240, 0.6);
        border-bottom: 1px solid rgba(226, 232, 240, 0.4);
        position: relative;
        transition: background-color 0.2s;
    }
    .dark .grid-cell {
        border-right-color: rgba(51, 65, 85, 0.5);
        border-bottom-color: rgba(51, 65, 85, 0.4);
    }
    .grid-cell:hover { background-color: rgba(241, 245, 249, 0.4); }
    .dark .grid-cell:hover { background-color: rgba(30, 41, 59, 0.4); }
    
    .grid-cell.weekend { background-color: rgba(248, 250, 252, 0.7); }
    .dark .grid-cell.weekend { background-color: rgba(15, 23, 42, 0.4); }

    /* Booking Pills */
    .booking-pill {
        position: absolute;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 20;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none !important;
        border: 1px solid rgba(255,255,255,0.25);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .booking-pill:hover {
        transform: translateY(-2px) scale(1.01);
        z-index: 25;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2), 0 4px 6px -2px rgba(0, 0, 0, 0.1);
        filter: brightness(1.05);
    }
    
    /* Gradients for Statuses */
    .status-confirmed { background: linear-gradient(135deg, #10b981 0%, #047857 100%); color: white; }
    .status-pending { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
    .status-cancelled { background: linear-gradient(135deg, #64748b 0%, #475569 100%); color: white; border: 1px dashed rgba(255,255,255,0.4); opacity: 0.8; }
    .status-cancel_pending { background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); color: white; }

    /* Today Indicator */
    .today-line {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #3b82f6, transparent);
        z-index: 15;
        left: 50%;
        transform: translateX(-50%);
        box-shadow: 0 0 12px rgba(59, 130, 246, 0.8);
    }
    
    .custom-tooltip {
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        background: rgba(15, 23, 42, 0.95);
        color: white;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 11px;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s;
        z-index: 50;
        pointer-events: none;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }
    .booking-pill:hover .custom-tooltip {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(-5px);
    }
</style>
@endpush

@section('content')
<!-- Header Controls -->
<div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4 bg-white dark:bg-slate-800/50 backdrop-blur-xl p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700/50">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-2xl shadow-lg shadow-indigo-500/30">
            <i class="fa-solid fa-calendar-alt"></i>
        </div>
        <div>
            <h2 class="text-3xl font-black text-slate-800 dark:text-white tracking-tight">
                {{ Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }}
            </h2>
            <p class="text-sm font-bold text-slate-400 mt-1 flex items-center gap-2">
                <i class="fa-solid fa-chart-gantt"></i> {{ __('bookings.occupancy_timeline') }}
            </p>
        </div>
    </div>
    
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.bookings.calendar', ['month' => date('m'), 'year' => date('Y')]) }}" class="px-5 py-2.5 bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200 rounded-xl text-sm font-black hover:bg-slate-200 dark:hover:bg-slate-600 transition shadow-sm">
            <i class="fa-solid fa-crosshairs mr-1"></i> {{ __('common.today') }}
        </a>
        <div class="flex bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 p-1.5 shadow-inner">
            <a href="{{ route('admin.bookings.calendar', ['month' => $month == 1 ? 12 : $month - 1, 'year' => $month == 1 ? $year - 1 : $year]) }}" class="px-5 py-2 rounded-lg text-slate-500 hover:bg-white hover:text-indigo-600 hover:shadow-sm dark:hover:bg-slate-800 dark:hover:text-indigo-400 transition text-sm font-bold flex items-center gap-2">
                <i class="fa-solid fa-arrow-left rtl:-scale-x-100"></i> {{ __('common.prev') }}
            </a>
            <div class="w-px bg-slate-200 dark:bg-slate-700 mx-1 my-1"></div>
            <a href="{{ route('admin.bookings.calendar', ['month' => $month == 12 ? 1 : $month + 1, 'year' => $month == 12 ? $year + 1 : $year]) }}" class="px-5 py-2 rounded-lg text-slate-500 hover:bg-white hover:text-indigo-600 hover:shadow-sm dark:hover:bg-slate-800 dark:hover:text-indigo-400 transition text-sm font-bold flex items-center gap-2">
                {{ __('common.next') }} <i class="fa-solid fa-arrow-right rtl:-scale-x-100"></i>
            </a>
        </div>
    </div>
</div>

<!-- Main Calendar Area -->
<div class="timeline-wrapper">
    <div class="timeline-container">
        <div class="timeline-grid" style="min-width: 1200px;">
            <!-- Corner Header -->
            <div class="room-header-corner">
                <span class="text-xs font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 flex items-center gap-2">
                    <i class="fa-solid fa-bed"></i> {{ __('nav.room_inventory') }}
                </span>
            </div>
            
            <!-- Dates Header -->
            @for($day = 1; $day <= $endDate->day; $day++)
                @php 
                    $currentDate = Carbon\Carbon::createFromDate($year, $month, $day);
                    $isWeekend = $currentDate->isWeekend();
                    $isToday = $currentDate->isToday();
                @endphp
                <div class="date-header {{ $isWeekend ? 'bg-slate-50 dark:bg-slate-800/50' : '' }}">
                    <div class="text-[10px] uppercase font-black tracking-wider {{ $isToday ? 'text-indigo-500' : 'text-slate-400' }}">{{ $currentDate->translatedFormat('D') }}</div>
                    <div class="text-base mt-1 font-black {{ $isToday ? 'text-white bg-indigo-600 rounded-lg w-8 h-8 mx-auto flex items-center justify-center shadow-md shadow-indigo-500/30' : 'text-slate-700 dark:text-slate-300' }}">{{ $day }}</div>
                </div>
            @endfor

            <!-- Rows -->
            @foreach($variants as $variant)
            @php
                // Stack Algorithm Setup
                $tracks = [];
                $bookingTracks = [];
                $sortedBookings = $variant->bookings->sortBy('check_in');
                
                foreach($sortedBookings as $b) {
                    $track = 0;
                    $start = Carbon\Carbon::parse($b->check_in)->startOfDay();
                    $end = Carbon\Carbon::parse($b->check_out)->startOfDay();
                    while(true) {
                        $conflict = false;
                        if(isset($tracks[$track])) {
                            foreach($tracks[$track] as $existing) {
                                // Add 1 day buffer to prevent back-to-back bookings looking glued together
                                if($start->lessThan($existing['end']) && $end->greaterThan($existing['start'])) {
                                    $conflict = true;
                                    break;
                                }
                            }
                        }
                        if(!$conflict) {
                            $tracks[$track][] = ['start' => $start, 'end' => $end];
                            $bookingTracks[$b->id] = $track;
                            break;
                        }
                        $track++;
                    }
                }
                $maxTracks = count($tracks) > 0 ? count($tracks) : 1;
                $rowHeight = max(90, $maxTracks * 44 + 30); // 44px per track + padding
            @endphp

            <!-- Room Info Label -->
            <div class="room-label group" style="height: {{ $rowHeight }}px;">
                <div class="flex items-start justify-between">
                    <div class="font-black text-slate-800 dark:text-white text-[15px] leading-tight group-hover:text-indigo-500 transition-colors">{{ $variant->room?->name ?? __('rooms.room') }}</div>
                    @if($variant->room)
                        @if($variant->room->cleaning_status === 'clean')
                            <div class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)]" title="Clean"></div>
                        @elseif($variant->room->cleaning_status === 'dirty')
                            <div class="w-2 h-2 rounded-full bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.8)] animate-pulse" title="Dirty"></div>
                        @elseif($variant->room->cleaning_status === 'maintenance')
                            <div class="w-2 h-2 rounded-full bg-amber-500 shadow-[0_0_8px_rgba(245,158,11,0.8)]" title="Maintenance"></div>
                        @endif
                    @endif
                </div>
                <div class="text-[12px] font-bold text-slate-500 dark:text-slate-400 mt-1">{{ $variant->name }}</div>
                <div class="mt-auto flex items-center gap-2 text-[10px] font-black uppercase tracking-wider text-slate-400 bg-slate-50 dark:bg-slate-800/50 px-2 py-1.5 rounded-lg w-fit border border-slate-100 dark:border-slate-700">
                    <i class="fa-solid fa-layer-group text-indigo-400"></i> {{ __('common.units') }}: {{ $variant->total_inventory }}
                </div>
            </div>

            <!-- Grid Cells & Bookings -->
            @for($day = 1; $day <= $endDate->day; $day++)
                @php 
                    $currentDate = Carbon\Carbon::createFromDate($year, $month, $day);
                    $isWeekend = $currentDate->isWeekend();
                    $isToday = $currentDate->isToday();
                @endphp
                <div class="grid-cell {{ $isWeekend ? 'weekend' : '' }}" style="height: {{ $rowHeight }}px;">
                    @if($isToday)
                        <div class="today-line"></div>
                    @endif

                    @foreach($variant->bookings as $booking)
                        @php
                            $bStart = Carbon\Carbon::parse($booking->check_in)->startOfDay();
                            $bEnd = Carbon\Carbon::parse($booking->check_out)->startOfDay();
                            $cDate = Carbon\Carbon::createFromDate($year, $month, $day)->startOfDay();
                            
                            // Draw block if it starts today, or if it started in the past but today is the 1st of the month
                            if ( ($bStart->equalTo($cDate)) || ($bStart->lessThan($startDate) && $day == 1) ) {
                                $spanDays = $cDate->diffInDays($bEnd);
                                if ($bEnd->greaterThan($endDate)) {
                                    $spanDays = $cDate->diffInDays($endDate) + 1;
                                }
                                
                                // Width calculation (add gap to allow borders to breathe)
                                $widthString = "calc((100% * {$spanDays}) + " . (($spanDays-1) * 1) . "px - 4px)";
                                $topPosition = 15 + ($bookingTracks[$booking->id] * 44);
                                $sourceIcon = $booking->source === 'Booking.com' ? 'fa-globe' : 'fa-hotel';
                        @endphp
                            <a href="{{ route('admin.bookings.show', $booking) }}" 
                               class="booking-pill status-{{ $booking->status }}" 
                               style="left: 2px; width: {{ $widthString }}; top: {{ $topPosition }}px; height: 36px;">
                                
                                <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                                    <i class="fa-solid {{ $sourceIcon }} text-[10px]"></i>
                                </div>
                                <span class="truncate">{{ $booking->user?->name ?? $booking->customer_name ?? __('bookings.guest') }}</span>
                                
                                @if($spanDays > 1)
                                    <span class="ml-auto opacity-70 text-[9px] font-black tracking-widest pl-2 border-l border-white/20">
                                        #{{ substr($booking->booking_number, -5) }}
                                    </span>
                                @endif
                                
                                <!-- Custom Tooltip -->
                                <div class="custom-tooltip">
                                    <div class="font-black text-[13px] mb-1">{{ $booking->user?->name ?? $booking->customer_name ?? __('bookings.guest') }}</div>
                                    <div class="text-slate-300 mb-1"><i class="fa-solid fa-calendar mr-1"></i> {{ $booking->check_in }} <i class="fa-solid fa-arrow-right mx-1"></i> {{ $booking->check_out }}</div>
                                    <div class="flex items-center gap-3 mt-2 pt-2 border-t border-slate-700">
                                        <span class="text-indigo-400 font-bold">${{ number_format($booking->total_amount, 2) }}</span>
                                        <span class="uppercase tracking-widest text-[9px] bg-slate-800 px-2 py-0.5 rounded">{{ $booking->source }}</span>
                                    </div>
                                </div>
                            </a>
                        @php } @endphp
                    @endforeach
                </div>
            @endfor
            @endforeach
        </div>
    </div>
</div>

<!-- Legend Area -->
<div class="mt-6 bg-white dark:bg-slate-800/80 backdrop-blur-md p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm flex flex-wrap items-center gap-x-8 gap-y-4">
    <div class="flex items-center gap-3">
        <span class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('bookings.booking_status') }}</span>
    </div>
    <div class="w-px h-6 bg-slate-200 dark:bg-slate-700 hidden md:block"></div>
    <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
        <div class="w-4 h-4 rounded-md shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%);"></div> {{ __('bookings.confirmed') }}
    </div>
    <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
        <div class="w-4 h-4 rounded-md shadow-sm" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);"></div> {{ __('bookings.pending') }}
    </div>
    <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
        <div class="w-4 h-4 rounded-md shadow-sm" style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);"></div> {{ __('bookings.cancelled') }}
    </div>
    <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
        <div class="w-4 h-4 rounded-md shadow-sm border border-slate-400 dashed" style="background: linear-gradient(135deg, #64748b 0%, #475569 100%); opacity: 0.8;"></div> {{ __('bookings.cancelled') }}
    </div>
    <div class="w-px h-6 bg-slate-200 dark:bg-slate-700 hidden md:block"></div>
    <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
        <div class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)]"></div> {{ __('common.clean') ?? 'Clean' }}
    </div>
    <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
        <div class="w-2 h-2 rounded-full bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.8)]"></div> {{ __('common.dirty') ?? 'Dirty' }}
    </div>
    <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
        <div class="w-2 h-2 rounded-full bg-amber-500 shadow-[0_0_8px_rgba(245,158,11,0.8)]"></div> {{ __('common.maintenance') ?? 'Maint.' }}
    </div>
    <div class="w-px h-6 bg-slate-200 dark:bg-slate-700 hidden md:block ml-auto"></div>
    <div class="flex items-center gap-4 text-xs font-bold text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-900 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700">
        <div class="flex items-center gap-1.5"><i class="fa-solid fa-globe text-blue-500 text-sm"></i> {{ __('nav.ota_channels') }}</div>
        <div class="w-1 h-1 rounded-full bg-slate-300"></div>
        <div class="flex items-center gap-1.5"><i class="fa-solid fa-hotel text-slate-500 text-sm"></i> {{ __('bookings.new_booking') }}</div>
    </div>
</div>
@endsection
