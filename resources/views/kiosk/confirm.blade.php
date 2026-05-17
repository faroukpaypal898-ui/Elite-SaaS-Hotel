@extends('layouts.guest')
@section('title', __('frontend.kiosk.confirm_title'))
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 to-indigo-900 p-6" x-data="{
    signed: false,
    init() {
        const c = this.$refs.canvas;
        const ctx = c.getContext('2d');
        let drawing = false;
        c.width = c.offsetWidth; c.height = c.offsetHeight;
        ctx.strokeStyle = '#0f172a'; ctx.lineWidth = 2.5; ctx.lineCap = 'round';
        const pos = (e) => {
            const r = c.getBoundingClientRect();
            const t = e.touches ? e.touches[0] : e;
            return { x: t.clientX - r.left, y: t.clientY - r.top };
        };
        const start = (e) => { e.preventDefault(); drawing = true; const p = pos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); };
        const move = (e) => { if (!drawing) return; e.preventDefault(); const p = pos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); this.signed = true; this.$refs.sig.value = c.toDataURL(); };
        const end = () => { drawing = false; };
        c.addEventListener('mousedown', start); c.addEventListener('mousemove', move); c.addEventListener('mouseup', end); c.addEventListener('mouseleave', end);
        c.addEventListener('touchstart', start); c.addEventListener('touchmove', move); c.addEventListener('touchend', end);
    },
    clearSig() { const c = this.$refs.canvas; c.getContext('2d').clearRect(0,0,c.width,c.height); this.signed = false; this.$refs.sig.value=''; }
}">
    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-2xl p-10">
        <div class="flex items-center justify-between mb-8 pb-6 border-b">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">{{ __('frontend.kiosk.confirm_title') }}</h1>
                <p class="text-slate-500 mt-1">{{ $branch->name }}</p>
            </div>
            <span class="text-2xl font-mono bg-indigo-50 text-indigo-700 px-4 py-2 rounded-lg">{{ $booking->booking_number }}</span>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-8">
            <div class="bg-slate-50 rounded-2xl p-5">
                <div class="text-xs font-semibold text-slate-500 uppercase mb-1">{{ __('frontend.kiosk.guest') }}</div>
                <div class="text-xl font-bold">{{ $booking->user->name }}</div>
                <div class="text-sm text-slate-600">{{ $booking->user->email }}</div>
            </div>
            <div class="bg-slate-50 rounded-2xl p-5">
                <div class="text-xs font-semibold text-slate-500 uppercase mb-1">{{ __('frontend.kiosk.room') }}</div>
                <div class="text-xl font-bold">{{ $booking->roomVariant->room->name ?? '—' }}</div>
                <div class="text-sm text-slate-600">{{ $booking->roomVariant->name ?? '' }}</div>
            </div>
            <div class="bg-slate-50 rounded-2xl p-5">
                <div class="text-xs font-semibold text-slate-500 uppercase mb-1">{{ __('frontend.kiosk.check_in') }}</div>
                <div class="text-lg font-bold">{{ \Carbon\Carbon::parse($booking->check_in)->format('D, M j, Y') }}</div>
            </div>
            <div class="bg-slate-50 rounded-2xl p-5">
                <div class="text-xs font-semibold text-slate-500 uppercase mb-1">{{ __('frontend.kiosk.check_out') }}</div>
                <div class="text-lg font-bold">{{ \Carbon\Carbon::parse($booking->check_out)->format('D, M j, Y') }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('branch.kiosk.checkin', ['branch'=>$branch->slug,'booking'=>$booking->id]) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('frontend.kiosk.upload_id') }}</label>
                <input type="file" name="id_document" accept="image/*" capture="environment"
                    class="w-full px-4 py-3 border-2 border-dashed border-slate-300 rounded-xl">
                <p class="text-xs text-slate-500 mt-1">{{ __('frontend.kiosk.upload_id_hint') }}</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('frontend.kiosk.signature') }}</label>
                <div class="border-2 border-slate-300 rounded-xl bg-slate-50 relative">
                    <canvas x-ref="canvas" class="w-full h-48 cursor-crosshair touch-none"></canvas>
                    <button type="button" @click="clearSig" class="absolute top-2 right-2 text-xs bg-white px-3 py-1 rounded-full border">{{ __('frontend.kiosk.clear') }}</button>
                </div>
                <input type="hidden" name="signature" x-ref="sig">
            </div>

            <label class="flex items-start gap-3 bg-amber-50 p-4 rounded-xl border border-amber-200">
                <input type="checkbox" name="agree_terms" value="1" required class="mt-1 w-5 h-5">
                <span class="text-sm text-slate-700">{{ __('frontend.kiosk.agree_terms') }}</span>
            </label>

            <div class="flex gap-3 pt-4">
                <a href="{{ route('branch.kiosk.welcome', ['branch'=>$branch->slug]) }}" class="flex-1 text-center py-4 border-2 border-slate-300 rounded-xl font-semibold text-slate-700 hover:bg-slate-50">
                    {{ __('frontend.kiosk.cancel') }}
                </a>
                <button type="submit" :disabled="!signed"
                    class="flex-[2] bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-lg font-bold py-4 rounded-xl shadow-lg transition">
                    {{ __('frontend.kiosk.complete_checkin') }} ✓
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
