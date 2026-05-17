@extends('layouts.guest')
@section('title', __('frontend.kiosk.done_title'))
@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-800 flex items-center justify-center p-8">
    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl p-12 text-center">
        <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-emerald-100 flex items-center justify-center">
            <svg class="w-14 h-14 text-emerald-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h1 class="text-4xl font-bold text-slate-900 mb-3">{{ __('frontend.kiosk.welcome_aboard') }}</h1>
        <p class="text-lg text-slate-600 mb-2">{{ $booking->user->name }}</p>
        <p class="text-slate-500 mb-8">{{ __('frontend.kiosk.checked_in_to', ['hotel' => $branch->name]) }}</p>

        <div class="bg-slate-50 rounded-2xl p-6 mb-8 inline-block">
            <div class="text-xs uppercase font-semibold text-slate-500 mb-2">{{ __('frontend.kiosk.your_room') }}</div>
            <div class="text-5xl font-bold text-indigo-600 mb-1">{{ $booking->roomVariant->room->room_number ?? $booking->roomVariant->room->name ?? '—' }}</div>
            <div class="text-sm text-slate-600">{{ $booking->roomVariant->name ?? '' }}</div>
        </div>

        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-5 mb-8">
            <p class="text-sm text-indigo-900 font-medium">📱 {{ __('frontend.kiosk.show_qr') }}</p>
            <div class="mt-3 inline-block bg-white p-3 rounded-lg">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($booking->booking_number) }}" alt="QR" class="w-44 h-44">
            </div>
            <p class="text-xs text-indigo-700 font-mono mt-2">{{ $booking->booking_number }}</p>
        </div>

        <p class="text-sm text-slate-500 mb-6">{{ __('frontend.kiosk.enjoy_stay') }}</p>

        <a href="{{ route('branch.kiosk.welcome', ['branch'=>$branch->slug]) }}"
            class="inline-block bg-slate-900 hover:bg-slate-800 text-white font-bold py-4 px-10 rounded-xl transition">
            {{ __('frontend.kiosk.done') }}
        </a>
    </div>
</div>
@endsection
