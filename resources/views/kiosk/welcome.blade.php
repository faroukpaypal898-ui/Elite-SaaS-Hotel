@extends('layouts.guest')
@section('title', __('frontend.kiosk.title'))
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-900 flex items-center justify-center p-8" x-data>
    <div class="w-full max-w-2xl bg-white/95 backdrop-blur rounded-3xl shadow-2xl p-12 text-center">
        <div class="text-7xl mb-6">🏨</div>
        <h1 class="text-4xl font-bold text-slate-900 mb-3">{{ __('frontend.kiosk.welcome_title', ['hotel' => $branch->name]) }}</h1>
        <p class="text-lg text-slate-600 mb-10">{{ __('frontend.kiosk.welcome_sub') }}</p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 mb-6 text-left">
                @foreach ($errors->all() as $err) <p>{{ $err }}</p> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('branch.kiosk.lookup', ['branch' => $branch->slug]) }}" class="space-y-5 text-left">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('frontend.kiosk.booking_number') }}</label>
                <input name="booking_number" required value="{{ old('booking_number') }}"
                    class="w-full text-2xl tracking-wider px-5 py-4 border-2 border-slate-300 rounded-xl focus:border-indigo-600 focus:outline-none uppercase"
                    placeholder="BK-XXXXX" autofocus>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('frontend.kiosk.last_name') }}</label>
                <input name="last_name" required value="{{ old('last_name') }}"
                    class="w-full text-2xl px-5 py-4 border-2 border-slate-300 rounded-xl focus:border-indigo-600 focus:outline-none">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xl font-bold py-5 rounded-xl transition shadow-lg">
                {{ __('frontend.kiosk.find_booking') }} →
            </button>
        </form>

        <p class="text-sm text-slate-500 mt-8">{{ __('frontend.kiosk.need_help') }}</p>
    </div>
</div>
@endsection
