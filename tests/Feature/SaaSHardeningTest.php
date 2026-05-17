<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomVariant;
use App\Models\Booking;
use App\Models\PricingRule;
use App\Models\UpsellItem;
use App\Models\Setting;
use App\Services\AvailabilityService;
use App\Services\LoyaltyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class SaaSHardeningTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_loyalty_tier_multiplier_logic()
    {
        $hotel = Hotel::factory()->create();
        $user = User::factory()->create([
            'hotel_id' => $hotel->id,
            'loyalty_tier' => 'gold',
            'loyalty_points_balance' => 0
        ]);

        $room = Room::factory()->create(['hotel_id' => $hotel->id]);
        $variant = RoomVariant::factory()->create([
            'hotel_id' => $hotel->id,
            'room_id' => $room->id
        ]);
        
        $booking = Booking::create([
            'booking_number' => 'TEST-' . uniqid(),
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'room_variant_id' => $variant->id,
            'total_amount' => 1000,
            'base_amount' => 1000,
            'check_in' => now(),
            'check_out' => now()->addDay(),
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        $loyaltyService = app(LoyaltyService::class);
        $loyaltyService->awardPoints($booking);

        $user->refresh();
        
        $this->assertEquals(1500, $user->loyalty_points_balance);
    }

    /** @test */
    public function test_price_freezing_integrity()
    {
        $hotel = Hotel::factory()->create();
        $room = Room::factory()->create(['hotel_id' => $hotel->id]);
        $variant = RoomVariant::factory()->create([
            'hotel_id' => $hotel->id,
            'room_id' => $room->id,
            'price' => 500
        ]);
        
        $user = User::factory()->create(['hotel_id' => $hotel->id]);

        $breakdown = ['base' => 500, 'rules' => []];
        $booking = Booking::create([
            'booking_number' => 'FREEZE-' . uniqid(),
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'room_variant_id' => $variant->id,
            'total_amount' => 500,
            'base_amount' => 500,
            'check_in' => now(),
            'check_out' => now()->addDay(),
            'price_breakdown' => $breakdown,
            'price_frozen_at' => now(),
            'status' => 'pending',
        ]);

        $variant->update(['price' => 9999]);

        $booking->refresh();
        $this->assertEquals(500, $booking->price_breakdown['base']);
        $this->assertNotEquals(9999, $booking->price_breakdown['base']);
    }

    /** @test */
    public function test_atomic_booking_prevents_overlap()
    {
        $hotel = Hotel::factory()->create();
        
        // Disable overbooking for exact overlap test
        Setting::create([
            'hotel_id' => $hotel->id,
            'key' => 'overbooking_tolerance',
            'value' => 0,
            'display_name' => 'Overbooking Tolerance',
            'group' => 'booking',
            'type' => 'number'
        ]);

        $room = Room::factory()->create(['hotel_id' => $hotel->id]);
        $variant = RoomVariant::factory()->create([
            'hotel_id' => $hotel->id,
            'room_id' => $room->id,
            'total_inventory' => 1
        ]);
        $user = User::factory()->create(['hotel_id' => $hotel->id]);

        $service = app(AvailabilityService::class);
        
        $checkIn = now()->addDays(10)->toDateString();
        $checkOut = now()->addDays(12)->toDateString();

        $booking1 = $service->lockAndBook($variant->id, $checkIn, $checkOut, function($v) use ($checkIn, $checkOut, $user) {
            return Booking::create([
                'booking_number' => 'LOCK1',
                'user_id' => $user->id,
                'hotel_id' => $v->hotel_id,
                'room_variant_id' => $v->id,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'total_amount' => 100,
                'base_amount' => 100,
                'status' => 'confirmed'
            ]);
        });

        $this->assertNotNull($booking1);

        $booking2 = $service->lockAndBook($variant->id, $checkIn, $checkOut, function($v) {
            return "Should not reach here";
        });

        $this->assertNull($booking2);
    }
}

