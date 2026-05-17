@extends('layouts.admin')

@section('title', 'Edit Booking - #' . $booking->booking_number)
@section('page_title', 'Edit Booking #' . $booking->booking_number)

@section('content')
<div class="mb-8 flex items-center justify-between">
    <a href="{{ route('admin.bookings.show', $booking) }}" class="group text-slate-500 hover:text-primary text-sm font-black transition-all flex items-center gap-3 uppercase tracking-widest">
        <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all border border-slate-100 dark:border-slate-700">
            <i class="fa-solid fa-arrow-left rtl:rotate-180"></i>
        </div>
        Back to Details
    </a>
</div>

<div class="w-full">
    @if ($errors->any())
        <div class="mb-8 p-6 bg-rose-50 border-2 border-rose-100 rounded-[2rem] text-rose-600">
            <div class="flex items-center gap-3 mb-4">
                <i class="fa-solid fa-circle-exclamation text-xl"></i>
                <h4 class="font-black uppercase tracking-tight">Validation Errors</h4>
            </div>
            <ul class="list-disc list-inside space-y-1 text-sm font-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="expected_version" value="{{ $booking->version }}">
        
        <div class="flex flex-col lg:flex-row gap-8">
            {{-- Main Config --}}
            <div class="flex-1 space-y-8">
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
                    <div class="p-10 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Modify Reservation</h3>
                    </div>
                    
                    <div class="p-10 space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {{-- Guest Selection --}}
                            <div class="space-y-3">
                                <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">Guest <span class="text-rose-500">*</span></label>
                                <select name="user_id" required class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ $booking->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Branch Selection --}}
                            <div class="space-y-3" @if(auth()->user()->branch_id) style="display:none;" @endif>
                                <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">Branch <span class="text-rose-500">*</span></label>
                                <select name="branch_id" required class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ $booking->branch_id == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Room Variant --}}
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">Room Category <span class="text-rose-500">*</span></label>
                            <select name="room_variant_id" required class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                                @foreach($variants as $variant)
                                    <option value="{{ $variant->id }}" {{ $booking->room_variant_id == $variant->id ? 'selected' : '' }}>[{{ $variant->room?->name }}] - {{ $variant->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {{-- Check-in --}}
                            <div class="space-y-3">
                                <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">Check-in Date <span class="text-rose-500">*</span></label>
                                <input type="date" name="check_in" value="{{ $booking->check_in ? $booking->check_in->format('Y-m-d') : '' }}" required 
                                       class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                            </div>

                            {{-- Check-out --}}
                            <div class="space-y-3">
                                <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">Check-out Date <span class="text-rose-500">*</span></label>
                                <input type="date" name="check_out" value="{{ $booking->check_out ? $booking->check_out->format('Y-m-d') : '' }}" required 
                                       class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar Actions --}}
            <div class="w-full lg:w-[400px] space-y-8">
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 space-y-8">
                    <div class="space-y-6">
                        {{-- Status --}}
                        <div class="space-y-4">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">Status</label>
                            <select name="status" required class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="checked_in" {{ $booking->status == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        {{-- Payment Status --}}
                        <div class="space-y-4">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">Payment Status</label>
                            <select name="payment_status" required class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                                <option value="unpaid" {{ $booking->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ $booking->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-8 border-t border-slate-50 dark:border-slate-700 space-y-4">
                        <button type="submit" class="w-full bg-primary hover:bg-black text-white px-8 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-primary/20 flex items-center justify-center gap-3">
                            <i class="fa-solid fa-save"></i> Update Booking
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
