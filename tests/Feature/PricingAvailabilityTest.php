<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Branch;
use App\Models\Room;
use App\Models\RoomVariant;
use App\Models\Booking;
use App\Services\AvailabilityService;
use App\Services\PricingEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_is_unavailable_if_dates_overlap()
    {
        $hotel = Hotel::factory()->create();
        $branch = Branch::factory()->create(['hotel_id' => $hotel->id]);
        $room = Room::factory()->create(['hotel_id' => $hotel->id, 'branch_id' => $branch->id, 'cleaning_status' => 'clean']);
        $variant = RoomVariant::factory()->create([
            'room_id' => $room->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'total_inventory' => 1
        ]);

        // Create an existing booking
        Booking::create([
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'room_variant_id' => $variant->id,
            'check_in' => '2026-06-01',
            'check_out' => '2026-06-05',
            'status' => 'confirmed',
            'user_id' => \App\Models\User::factory()->create(['hotel_id' => $hotel->id])->id,
            'booking_number' => 'TEST123',
            'total_amount' => 500,
            'base_amount' => 500,
        ]);

        $service = app(AvailabilityService::class);

        // Overlapping dates
        $this->assertFalse($service->isAvailable($variant, '2026-06-02', '2026-06-04'));
        $this->assertFalse($service->isAvailable($variant, '2026-05-30', '2026-06-02'));
        $this->assertFalse($service->isAvailable($variant, '2026-06-04', '2026-06-10'));

        // Non-overlapping dates
        $this->assertTrue($service->isAvailable($variant, '2026-05-20', '2026-06-01'));
        $this->assertTrue($service->isAvailable($variant, '2026-06-05', '2026-06-10'));
    }

    public function test_pricing_engine_calculates_correct_nights()
    {
        $hotel = Hotel::factory()->create();
        $branch = Branch::factory()->create(['hotel_id' => $hotel->id]);
        $room = Room::factory()->create(['hotel_id' => $hotel->id, 'branch_id' => $branch->id]);
        $variant = RoomVariant::factory()->create([
            'room_id' => $room->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'price' => 150
        ]);

        $engine = app(PricingEngine::class);
        $result = $engine->calculate($variant, '2026-07-01', '2026-07-04'); // 3 nights

        $this->assertEquals(3, $result['nights']);
        $this->assertEquals(450, $result['final_total']);
    }
}
