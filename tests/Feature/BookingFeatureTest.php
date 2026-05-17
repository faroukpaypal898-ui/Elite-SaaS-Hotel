<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Room;
use App\Models\Hotel;
use App\Models\RoomVariant;
use App\Models\Setting;
use Carbon\Carbon;

class BookingFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_overbooking_policy_prevents_booking_when_disabled()
    {
        $hotel = Hotel::factory()->create();
        $user = User::factory()->create(['hotel_id' => $hotel->id]);
        
        $room = Room::factory()->create(['hotel_id' => $hotel->id]);
        $variant = RoomVariant::factory()->create([
            'room_id' => $room->id,
            'hotel_id' => $hotel->id,
            'name' => 'Standard',
            'price' => 100,
            'total_inventory' => 1,
            'status' => 1
        ]);

        Setting::create([
            'hotel_id' => $hotel->id,
            'key' => 'overbooking_tolerance',
            'value' => 0,
            'display_name' => 'Overbooking Tolerance',
            'group' => 'booking',
            'type' => 'number'
        ]);

        $checkIn = Carbon::now()->addDays(2)->format('Y-m-d');
        $checkOut = Carbon::now()->addDays(4)->format('Y-m-d');

        \App\Models\Booking::create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'room_variant_id' => $variant->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'status' => 'confirmed',
            'total_amount' => 200,
            'booking_number' => 'TEST-' . uniqid(),
        ]);

        $availability = new \App\Services\AvailabilityService();
        $isAvailable = $availability->isAvailable($variant, $checkIn, $checkOut);

        $this->assertFalse($isAvailable);
    }
}
