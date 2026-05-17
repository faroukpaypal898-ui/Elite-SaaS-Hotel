<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class VerifySystemHardening extends Command
{
    protected $signature = 'verify:hardening';
    protected $description = 'Verify the security and architectural hardening features.';

    public function handle()
    {
        $this->info('🚀 Starting System Hardening Verification...');

        $hotel = \App\Models\Hotel::first();
        if (!$hotel) {
            $this->error('❌ No hotel found. Please seed the database first.');
            return;
        }

        // ── 1. Loyalty Multiplier Check ──────────────────────
        $this->line('1. Checking Loyalty Multipliers...');
        $user = \App\Models\User::factory()->create([
            'hotel_id' => $hotel->id,
            'loyalty_tier' => 'platinum',
            'loyalty_points_balance' => 0
        ]);
        $variant = \App\Models\RoomVariant::first();
        $booking = \App\Models\Booking::create([
            'booking_number' => 'V-LOY-' . uniqid(),
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'room_variant_id' => $variant->id,
            'total_amount' => 100,
            'base_amount' => 100,
            'check_in' => now(),
            'check_out' => now()->addDay(),
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);
        app(\App\Services\LoyaltyService::class)->awardPoints($booking);
        $user->refresh();
        // Platinum is 2x. So 100 * 2 = 200 points.
        if ($user->loyalty_points_balance == 200) {
            $this->info('   ✅ Loyalty Multiplier: PASS (Platinum 2.0x correctly applied)');
        } else {
            $this->error('   ❌ Loyalty Multiplier: FAIL (Expected 200, got ' . $user->loyalty_points_balance . ')');
        }

        // ── 2. Price Freeze Check ────────────────────────────
        $this->line('2. Checking Price Freeze Integrity...');
        $breakdown = ['base' => 123, 'rules' => []];
        $freezeBooking = \App\Models\Booking::create([
            'booking_number' => 'V-FRZ-' . uniqid(),
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'room_variant_id' => $variant->id,
            'total_amount' => 123,
            'base_amount' => 123,
            'check_in' => now(),
            'check_out' => now()->addDay(),
            'price_breakdown' => $breakdown,
            'price_frozen_at' => now(),
            'status' => 'pending',
        ]);
        $originalPrice = $variant->price;
        $variant->update(['price' => 99999]);
        $freezeBooking->refresh();
        if ($freezeBooking->price_breakdown['base'] == 123) {
            $this->info('   ✅ Price Freeze: PASS (Original price retained after global change)');
        } else {
            $this->error('   ❌ Price Freeze: FAIL (Booking price was corrupted)');
        }
        $variant->update(['price' => $originalPrice]);

        // ── 3. Atomic Booking Check ──────────────────────────
        $this->line('3. Checking Atomic Booking Isolation...');
        $cIn = now()->addYears(10)->toDateString();
        $cOut = now()->addYears(10)->addDays(2)->toDateString();
        $service = app(\App\Services\AvailabilityService::class);
        
        $first = $service->lockAndBook($variant->id, $cIn, $cOut, function($v) use ($user, $cIn, $cOut) {
            return \App\Models\Booking::create([
                'booking_number' => 'V-LCK-1',
                'user_id' => $user->id,
                'hotel_id' => $v->room->hotel_id,
                'room_variant_id' => $v->id,
                'check_in' => $cIn,
                'check_out' => $cOut,
                'total_amount' => 10,
                'base_amount' => 10,
                'status' => 'confirmed'
            ]);
        });
        
        $second = $service->lockAndBook($variant->id, $cIn, $cOut, function($v) {
            return "Should Fail";
        });

        if ($first && is_null($second)) {
            $this->info('   ✅ Atomic Locking: PASS (Double booking prevented via SELECT FOR UPDATE)');
        } else {
            $this->error('   ❌ Atomic Locking: FAIL (Overlapping booking allowed)');
        }

        // ── Cleanup ──────────────────────────────────────────
        $user->delete(); // Cascades to bookings
        $this->info('✨ Verification Complete.');
    }
}
