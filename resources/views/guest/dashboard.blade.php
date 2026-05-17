@extends('guest.layout')

@section('content')
<div class="animate-up">
    <!-- Welcome Section -->
    <div class="mb-4">
        <h2 style="margin-bottom: 0.25rem;">Hello, {{ explode(' ', $booking->customer->name ?? 'Guest')[0] }}!</h2>
        <p class="text-muted" style="margin-top: 0;">Welcome to your room <strong>{{ $booking->room->room_number }}</strong></p>
    </div>

    <!-- Booking Summary Card -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
            <div>
                <div style="font-size: 0.75rem; color: var(--text-muted); text-uppercase; font-weight: 700; letter-spacing: 0.05em;">Your Stay</div>
                <div style="font-weight: 700; font-size: 1.1rem;">{{ $booking->check_in->format('M d') }} - {{ $booking->check_out->format('M d') }}</div>
            </div>
            <span class="status-badge status-active">Live Now</span>
        </div>
        <div style="display: flex; gap: 1rem; border-top: 1px solid #f1f5f9; padding-top: 1rem;">
            <div style="flex: 1;">
                <div style="font-size: 0.7rem; color: var(--text-muted);">Room Type</div>
                <div style="font-size: 0.85rem; font-weight: 600;">{{ $booking->room->type }}</div>
            </div>
            <div style="flex: 1;">
                <div style="font-size: 0.7rem; color: var(--text-muted);">Guests</div>
                <div style="font-size: 0.85rem; font-weight: 600;">{{ $booking->guests_count ?? 1 }} Adults</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
        <form action="{{ route('guest.request-service', $session->token) }}" method="POST">
            @csrf
            <input type="hidden" name="service_type" value="Room Cleaning">
            <button type="submit" class="card" style="width: 100%; text-align: left; cursor: pointer; padding: 1.5rem 1.25rem; border: none; transition: 0.2s;">
                <div style="background: #eff6ff; color: #3b82f6; width: 40px; height: 40px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 0.75rem;">
                    <i class="fa-solid fa-broom"></i>
                </div>
                <div style="font-weight: 700; font-size: 0.9rem;">Clean Room</div>
                <div style="font-size: 0.7rem; color: var(--text-muted);">Housekeeping</div>
            </button>
        </form>

        <form action="{{ route('guest.request-service', $session->token) }}" method="POST">
            @csrf
            <input type="hidden" name="service_type" value="Fresh Towels">
            <button type="submit" class="card" style="width: 100%; text-align: left; cursor: pointer; padding: 1.5rem 1.25rem; border: none; transition: 0.2s;">
                <div style="background: #fef2f2; color: #ef4444; width: 40px; height: 40px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 0.75rem;">
                    <i class="fa-solid fa-rug"></i>
                </div>
                <div style="font-weight: 700; font-size: 0.9rem;">Fresh Towels</div>
                <div style="font-size: 0.7rem; color: var(--text-muted);">Express Service</div>
            </button>
        </form>
    </div>

    <!-- Promotion / Offer Banner / Loyalty -->
    @if($booking->user)
    <div class="card" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; border: none; margin-bottom: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
            <div style="font-weight: 700; font-size: 1.1rem;">Loyalty Rewards</div>
            <span style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 4px;">{{ $booking->user->loyalty_tier ?? 'Bronze' }}</span>
        </div>
        <div style="display: flex; align-items: baseline; gap: 0.5rem;">
            <span style="font-size: 2rem; font-weight: 900;">{{ number_format($booking->user->loyalty_points_balance) }}</span>
            <span style="font-size: 0.9rem; opacity: 0.8;">Points Available</span>
        </div>
        <p style="font-size: 0.75rem; opacity: 0.7; margin-top: 0.5rem;">Earn points on every stay and redeem for future discounts!</p>
    </div>
    @endif

    <div class="card" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; border: none;">
        <div style="font-weight: 700; font-size: 1.1rem; margin-bottom: 0.25rem;">Spa & Wellness</div>
        <p style="font-size: 0.85rem; opacity: 0.9; margin-bottom: 1rem;">Get 20% off all treatments today between 2 PM - 5 PM.</p>
        <button style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.4); color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600; cursor: pointer;">View Menu</button>
    </div>

    <!-- Express Checkout -->
    <div style="margin-top: 2rem; text-align: center;">
        <form action="{{ route('guest.checkout', $session->token) }}" method="POST">
            @csrf
            <button type="submit" class="btn-primary" style="background: #1e293b;">
                <i class="fa-solid fa-door-open me-2"></i> Express Checkout
            </button>
        </form>
        <p class="text-muted" style="font-size: 0.75rem; margin-top: 0.75rem;">Checking out early? Let us know!</p>
    </div>
</div>

<style>
    .card:active { transform: scale(0.97); }
</style>
@endsection
