@extends('layouts.admin')

@section('title', __('bookings.booking_details') . ' - #' . $booking->booking_number)
@section('page_title', __('bookings.booking_details') . ' #' . $booking->booking_number)

@section('content')
<div x-data="{ 
    chargeOpen: false, 
    uploadOpen: false, 
    requestOpen: false,
    init() {
        console.log('Front Office Command Center Initialized');
    }
}" class="relative">

    {{-- Top Action Bar --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.bookings.index') }}" class="group text-slate-500 hover:text-primary text-sm font-black transition-all flex items-center gap-3 uppercase tracking-widest">
                <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all border border-slate-100 dark:border-slate-700">
                    <i class="fa-solid fa-arrow-left rtl:rotate-180"></i>
                </div>
                {{ __('bookings.back_to_bookings') }}
            </a>
            <a href="{{ route('admin.bookings.edit', $booking) }}" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-primary transition-all flex items-center gap-2 ml-4">
                <i class="fa-solid fa-pen-to-square"></i> Edit Data
            </a>
        </div>

        <div class="flex items-center gap-4">
            @if($booking->status !== 'checked_in' && $booking->status !== 'completed' && $booking->status !== 'cancelled')
            <form action="{{ route('admin.front-office.check-in', $booking) }}" method="POST">
                @csrf
                <input type="hidden" name="expected_version" value="{{ $booking->version }}">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-indigo-700 transition shadow-xl shadow-indigo-600/20">
                    <i class="fa-solid fa-plane-arrival mr-2"></i> {{ __('bookings.check_in') }}
                </button>
            </form>
            @endif

            @if($booking->status === 'checked_in')
            <form action="{{ route('admin.front-office.check-out', $booking) }}" method="POST">
                @csrf
                <input type="hidden" name="expected_version" value="{{ $booking->version }}">
                <button type="submit" class="bg-rose-600 text-white px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-rose-700 transition shadow-xl shadow-rose-600/20">
                    <i class="fa-solid fa-plane-departure mr-2"></i> {{ __('bookings.check_out') }}
                </button>
            </form>
            @endif

            <a href="{{ route('admin.bookings.invoice', $booking) }}" download class="bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 text-slate-700 dark:text-slate-300 px-6 py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-sm flex items-center gap-3 hover:border-rose-500 hover:text-rose-500">
                <i class="fa-solid fa-file-pdf"></i> {{ __('bookings.download_invoice') }}
            </a>
            
            <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="expected_version" value="{{ $booking->version }}">
                <select name="status" onchange="this.form.submit()" class="bg-slate-900 text-white px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] border-none focus:ring-2 focus:ring-primary outline-none cursor-pointer shadow-xl shadow-slate-900/20">
                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>{{ __('common.pending') }}</option>
                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>{{ __('bookings.confirm_booking') }}</option>
                    <option value="checked_in" {{ $booking->status == 'checked_in' ? 'selected' : '' }}>{{ __('bookings.checked_in') ?? 'Checked In' }}</option>
                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>{{ __('bookings.completed') ?? 'Completed' }}</option>
                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>{{ __('bookings.cancel_booking') }}</option>
                </select>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Main Details --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Booking Summary Card --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-10 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between">
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 bg-primary rounded-2xl flex items-center justify-center text-white text-3xl shadow-lg shadow-primary/30">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tight">#{{ $booking->booking_number }}</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 font-medium">{{ __('bookings.source') }}: {{ $booking->source }}</p>
                        </div>
                    </div>
                    <span class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest {{ $booking->status === 'confirmed' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-amber-50 text-amber-600 border-amber-100' }} border">
                        {{ __('bookings.' . $booking->status) }}
                    </span>
                </div>

                <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-10">
                    {{-- Guest Info --}}
                    <div class="space-y-6">
                        <div class="flex items-start gap-5">
                            <div class="w-12 h-12 bg-slate-50 dark:bg-slate-900 rounded-2xl flex items-center justify-center text-slate-400 border border-slate-100 dark:border-slate-700 shadow-sm">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-1.5">{{ __('bookings.guest_name') }}</label>
                                <div class="text-lg font-black text-slate-900 dark:text-white">{{ $booking->user?->name ?? 'Guest' }}</div>
                                <div class="text-xs font-bold text-slate-400">{{ $booking->user?->email ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-5">
                            <div class="w-12 h-12 bg-slate-50 dark:bg-slate-900 rounded-2xl flex items-center justify-center text-slate-400 border border-slate-100 dark:border-slate-700 shadow-sm flex-shrink-0">
                                <i class="fa-solid fa-bed"></i>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-1.5">{{ __('bookings.room_type') }} ({{ $groupBookings->count() }})</label>
                                <div class="space-y-3 mt-2">
                                    @foreach($groupBookings as $gb)
                                    <div>
                                        <div class="text-md font-black text-slate-900 dark:text-white">{{ $gb->variant?->room?->name }}</div>
                                        <div class="text-[10px] font-black text-primary uppercase tracking-widest">{{ $gb->variant?->name }}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Stay Info --}}
                    <div class="space-y-6">
                        <div class="flex items-start gap-5">
                            <div class="w-12 h-12 bg-slate-50 dark:bg-slate-900 rounded-2xl flex items-center justify-center text-slate-400 border border-slate-100 dark:border-slate-700 shadow-sm">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-2">{{ __('bookings.stay_period') }}</label>
                                <div class="flex items-center gap-4">
                                    <div class="text-center">
                                        <div class="text-sm font-black text-slate-900 dark:text-white">{{ $booking->check_in }}</div>
                                        <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-0.5">{{ __('bookings.check_in') }}</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right text-slate-200"></i>
                                    <div class="text-center">
                                        <div class="text-sm font-black text-slate-900 dark:text-white">{{ $booking->check_out }}</div>
                                        <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-0.5">{{ __('bookings.check_out') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-5">
                            <div class="w-12 h-12 bg-slate-50 dark:bg-slate-900 rounded-2xl flex items-center justify-center text-slate-400 border border-slate-100 dark:border-slate-700 shadow-sm">
                                <i class="fa-solid fa-building"></i>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-1.5">{{ __('common.branch') }}</label>
                                <div class="text-lg font-black text-slate-900 dark:text-white">{{ $booking->hotel?->name }}</div>
                                <div class="text-xs font-black text-emerald-600 uppercase tracking-widest">{{ $booking->branch?->name }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Operational Folio --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-10 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex justify-between items-center">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Operational Folio</h3>
                    <button @click="chargeOpen = true" class="px-6 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-primary transition shadow-lg">
                        <i class="fa-solid fa-plus mr-1"></i> Post Charge
                    </button>
                </div>

                <div class="p-10">
                    <div class="space-y-8">
                        {{-- Room Charges --}}
                        <div>
                            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                                <i class="fa-solid fa-bed text-primary"></i> Accommodation Charges
                            </h4>
                            @foreach($groupBookings as $gb)
                                <div class="mb-4">
                                    <div class="flex justify-between items-center text-xs mb-2">
                                        <span class="font-bold text-slate-700 dark:text-slate-200">{{ $gb->variant?->room?->name }} ({{ $gb->variant?->name }})</span>
                                        <span class="font-black text-slate-900 dark:text-white">${{ number_format($gb->total_amount, 2) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Upsells --}}
                        @if($booking->upsells->count() > 0)
                        <div class="pt-6 border-t border-slate-50 dark:border-slate-700">
                            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                                <i class="fa-solid fa-star text-amber-500"></i> Premium Upsells
                            </h4>
                            @foreach($booking->upsells as $upsell)
                            <div class="flex justify-between items-center text-xs mb-2">
                                <span class="font-medium text-slate-500">{{ $upsell->name }} (x{{ $upsell->pivot->quantity }})</span>
                                <span class="font-black text-slate-900 dark:text-white">${{ number_format($upsell->pivot->price_at_booking * $upsell->pivot->quantity, 2) }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        {{-- Extra Charges --}}
                        @if($booking->serviceRequests->where('actual_cost', '>', 0)->count() > 0)
                        <div class="pt-6 border-t border-slate-50 dark:border-slate-700">
                            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                                <i class="fa-solid fa-bell text-indigo-500"></i> Service & Extra Charges
                            </h4>
                            @foreach($booking->serviceRequests->where('actual_cost', '>', 0) as $charge)
                            <div class="flex justify-between items-center text-xs mb-2">
                                <div>
                                    <span class="font-medium text-slate-500">{{ $charge->title }}</span>
                                    <p class="text-[9px] text-slate-400 italic">Posted by {{ $charge->requester?->name ?? 'System' }} on {{ $charge->created_at->format('M d, H:i') }}</p>
                                </div>
                                <span class="font-black text-rose-600 dark:text-rose-400">+${{ number_format($charge->actual_cost, 2) }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        {{-- Total --}}
                        @php
                            $roomTotal = $groupBookings->sum('total_amount');
                            $upsellTotal = $booking->upsells->sum(fn($u) => $u->pivot->price_at_booking * $u->pivot->quantity);
                            $serviceTotal = $booking->serviceRequests->sum('actual_cost');
                            $grandTotal = $roomTotal + $upsellTotal + $serviceTotal;
                        @endphp
                        <div class="pt-8 border-t-2 border-slate-100 dark:border-slate-700 mt-6 flex justify-between items-end">
                            <div>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-1">Total Outstanding</span>
                                <span class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter">${{ number_format($grandTotal, 2) }}</span>
                            </div>
                            <div class="text-right">
                                 <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-1">Payment Status</span>
                                 <span class="px-6 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest {{ $booking->payment_status === 'paid' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white animate-pulse' }} shadow-lg">
                                    {{ $booking->payment_status }}
                                 </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-8">
            {{-- Special Requests --}}
            <div class="bg-indigo-600 rounded-[2.5rem] p-10 text-white shadow-xl shadow-indigo-500/20 relative overflow-hidden group">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all duration-700"></div>
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center">
                            <i class="fa-solid fa-quote-left text-xl"></i>
                        </div>
                        <button @click="requestOpen = true" class="text-[10px] font-black uppercase tracking-widest bg-white/10 hover:bg-white/20 px-3 py-1 rounded-lg transition">
                            <i class="fa-solid fa-pen mr-1"></i> Edit
                        </button>
                    </div>
                    <h4 class="text-lg font-black uppercase tracking-tight mb-4">Special Requests</h4>
                    <p class="text-indigo-100 text-sm font-medium leading-relaxed italic">
                        "{{ $booking->special_requests ?? 'None' }}"
                    </p>
                </div>
            </div>

            {{-- Guest Documents --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 space-y-6">
                <div class="flex justify-between items-center">
                    <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Guest Documents</h4>
                    <button @click="uploadOpen = true" class="text-[9px] font-black text-primary uppercase tracking-widest">
                        <i class="fa-solid fa-upload mr-1"></i> Upload
                    </button>
                </div>
                <div class="space-y-4">
                    @forelse($booking->guestDocuments as $doc)
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-lg">
                                <i class="fa-solid {{ $doc->document_type === 'passport' ? 'fa-passport' : 'fa-id-card' }}"></i>
                            </div>
                            <div>
                                <div class="text-xs font-black text-slate-900 dark:text-white uppercase">{{ $doc->document_type }}</div>
                                <div class="text-[9px] font-bold {{ $doc->is_verified ? 'text-emerald-500' : 'text-amber-500 animate-pulse' }} uppercase tracking-widest mt-0.5">
                                    {{ $doc->is_verified ? 'Verified' : 'Pending' }}
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.bookings.documents.download', $doc) }}" class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 flex items-center justify-center text-slate-400 hover:text-primary transition-colors">
                                <i class="fa-solid fa-download"></i>
                            </a>
                            @if(!$doc->is_verified)
                            <form action="{{ route('admin.bookings.documents.verify', $doc) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center hover:bg-emerald-600 transition-colors shadow-lg shadow-emerald-500/20">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 font-bold italic text-center py-4">No documents uploaded yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Room Status --}}
            @if($booking->room)
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 space-y-6">
                <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Room Assignment</h4>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl {{ $booking->room->cleaning_status === 'clean' ? 'bg-emerald-500' : 'bg-amber-500' }} flex items-center justify-center text-white text-2xl shadow-lg">
                        <i class="fa-solid fa-door-open"></i>
                    </div>
                    <div>
                        <div class="text-xl font-black text-slate-900 dark:text-white">{{ $booking->room->name }}</div>
                        <div class="flex gap-2 mt-1">
                            <span class="px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-900 text-[8px] font-black uppercase tracking-widest text-slate-500">
                                {{ $booking->room->operational_status }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full {{ $booking->room->cleaning_status === 'clean' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }} text-[8px] font-black uppercase tracking-widest">
                                {{ $booking->room->cleaning_status }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-50 dark:border-slate-700">
                    <a href="{{ route('admin.front-office.room-status') }}" class="text-[10px] font-black text-indigo-500 uppercase tracking-widest hover:underline">
                        Manage Inventory <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            @endif

            {{-- Quick Audit --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 space-y-6">
                <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Quick Audit</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500 font-bold">Created At</span>
                        <span class="text-slate-900 dark:text-white font-black">{{ $booking->created_at->format('d M, Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500 font-bold">Identity Check</span>
                        @php $isAnyVerified = $booking->guestDocuments()->where('is_verified', true)->exists(); @endphp
                        <span class="{{ $isAnyVerified ? 'text-emerald-500' : 'text-amber-500 animate-pulse' }} font-black flex items-center gap-1.5 uppercase cursor-help" title="{{ $isAnyVerified ? 'Guest identity has been verified' : 'Requires document upload and manual verification' }}">
                            <i class="fa-solid {{ $isAnyVerified ? 'fa-circle-check' : 'fa-triangle-exclamation' }}"></i> {{ $isAnyVerified ? 'Verified' : 'Required' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modals Container (Inside x-data) --}}
    
    {{-- Post Charge Modal --}}
    <template x-if="chargeOpen">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6">
            <div @click="chargeOpen = false" class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>
            <div class="relative bg-white dark:bg-slate-800 w-full max-w-md rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
                <div class="p-8 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex justify-between items-center">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Post New Charge</h3>
                    <button @click="chargeOpen = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-times"></i></button>
                </div>
                <form action="{{ route('admin.bookings.post-charge', $booking) }}" method="POST" class="p-8 space-y-6">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Item Name</label>
                        <input type="text" name="title" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 text-sm font-bold">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Amount ($)</label>
                            <input type="number" step="0.01" name="amount" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 text-sm font-bold">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Category</label>
                            <select name="type" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 text-sm font-bold">
                                <option value="concierge">Concierge</option>
                                <option value="spa">Spa</option>
                                <option value="laundry">Laundry</option>
                                <option value="food">Food & Beverage</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full py-5 bg-primary text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-primary/20 hover:bg-black transition-all">Add to Folio</button>
                </form>
            </div>
        </div>
    </template>

    {{-- Upload Document Modal --}}
    <template x-if="uploadOpen">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6">
            <div @click="uploadOpen = false" class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>
            <div class="relative bg-white dark:bg-slate-800 w-full max-w-md rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
                <div class="p-8 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex justify-between items-center">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Upload Document</h3>
                    <button @click="uploadOpen = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-times"></i></button>
                </div>
                <form action="{{ route('admin.bookings.documents.upload', $booking) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Document Type</label>
                        <select name="document_type" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 text-sm font-bold">
                            <option value="passport">Passport</option>
                            <option value="id_card">ID Card</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Select File</label>
                        <input type="file" name="document" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 text-sm font-bold">
                    </div>
                    <button type="submit" class="w-full py-5 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-indigo-500/20 hover:bg-black transition-all">Upload & Verify</button>
                </form>
            </div>
        </div>
    </template>

    {{-- Edit Special Requests Modal --}}
    <template x-if="requestOpen">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6">
            <div @click="requestOpen = false" class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>
            <div class="relative bg-white dark:bg-slate-800 w-full max-w-lg rounded-[2.5rem] shadow-2xl p-10 text-slate-900 dark:text-white animate-in zoom-in-95 duration-200">
                <h3 class="text-2xl font-black uppercase tracking-tight mb-6">Update Special Requests</h3>
                <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="expected_version" value="{{ $booking->version }}">
                    {{-- Partial update: only send the field we are changing --}}

                    <textarea name="special_requests" rows="5" class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-6 text-sm font-bold focus:ring-primary mb-6">{{ $booking->special_requests }}</textarea>
                    
                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 py-4 bg-primary text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-primary/20">Save Changes</button>
                        <button type="button" @click="requestOpen = false" class="px-8 py-4 bg-slate-100 dark:bg-slate-700 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>
@endsection
