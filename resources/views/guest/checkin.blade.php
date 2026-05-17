@extends('guest.layout')

@section('content')
<div class="animate-up">
    <div class="mb-8 text-center">
        <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
            <i class="fa-solid fa-hotel"></i>
        </div>
        <h2 class="font-black text-2xl text-slate-800">Welcome to {{ $hotel->name }}</h2>
        <p class="text-slate-500">Your room is ready. Let's get you checked in!</p>
    </div>

    <div class="card p-0 overflow-hidden mb-8">
        <div class="p-6 bg-slate-50 border-b border-slate-100">
            <div class="flex justify-between items-center">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Your Reservation</span>
                <span class="text-xs font-bold text-indigo-600">#{{ $booking->id }}</span>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex justify-between">
                <span class="text-sm text-slate-500">Room</span>
                <span class="text-sm font-bold text-slate-800">{{ $booking->room->room_number }} ({{ $booking->room->type }})</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-slate-500">Dates</span>
                <span class="text-sm font-bold text-slate-800">{{ $booking->check_in->format('M d') }} - {{ $booking->check_out->format('M d') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-slate-500">Guests</span>
                <span class="text-sm font-bold text-slate-800">{{ $booking->guests_count ?? 1 }} Adults</span>
            </div>
        </div>
    </div>

    <form action="{{ route('guest.checkin', $session->token) }}" method="POST">
        @csrf
        <div class="card mb-8">
            <h4 class="font-bold text-slate-800 mb-4">Registration Card</h4>
            <p class="text-xs text-slate-500 mb-6">By clicking the button below, you confirm that the details above are correct and you agree to our house rules.</p>
            
            <div class="flex items-center gap-3 p-4 bg-indigo-50 rounded-2xl text-indigo-700 text-xs font-bold">
                <i class="fa-solid fa-circle-info"></i>
                <span>Your digital key will be activated after check-in.</span>
            </div>
        </div>

        <button type="submit" class="btn-primary" style="height: 60px; font-size: 1rem; border-radius: 1.25rem; box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);">
            Complete Self Check-in
        </button>
    </form>

    <div class="mt-8 text-center">
        <a href="#" class="text-xs font-bold text-slate-400">Need help? Contact Reception</a>
    </div>
</div>
@endsection
