<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Branch;
use App\Models\Room;
use App\Models\RoomVariant;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class BookingCancellationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_guest_can_request_cancellation_with_full_refund()
    {
        $hotel = Hotel::factory()->create(['subdomain' => 'paradise']);
        $branch = Branch::factory()->create(['hotel_id' => $hotel->id]);
        $room = Room::factory()->create(['hotel_id' => $hotel->id, 'branch_id' => $branch->id]);
        $variant = RoomVariant::factory()->create(['room_id' => $room->id, 'hotel_id' => $hotel->id, 'price' => 100]);
        $user = User::factory()->create(['hotel_id' => $hotel->id]);

        // Create a confirmed booking 72 hours in the future
        $booking = Booking::create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'room_variant_id' => $variant->id,
            'check_in' => Carbon::now()->addDays(3)->format('Y-m-d'),
            'check_out' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'total_amount' => 200,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'booking_number' => 'TEST123',
        ]);

        $response = $this->actingAs($user)
            ->post(route('booking.request-cancellation', [
                'subdomain' => 'paradise',
                'booking' => $booking->id
            ]));

        $response->assertStatus(302);
        $response->assertSessionHas('success');
        $this->assertStringContainsString('100%', session('success'));
        
        $this->assertEquals('cancelled', $booking->fresh()->status);
    }

    public function test_guest_can_request_cancellation_with_partial_refund()
    {
        $hotel = Hotel::factory()->create(['subdomain' => 'paradise']);
        $branch = Branch::factory()->create(['hotel_id' => $hotel->id]);
        $room = Room::factory()->create(['hotel_id' => $hotel->id, 'branch_id' => $branch->id]);
        $variant = RoomVariant::factory()->create(['room_id' => $room->id, 'hotel_id' => $hotel->id, 'price' => 100]);
        $user = User::factory()->create(['hotel_id' => $hotel->id]);

        // Create a confirmed booking 30 hours in the future (between 24h and 48h)
        $booking = Booking::create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'room_variant_id' => $variant->id,
            'check_in' => Carbon::now()->addHours(30)->format('Y-m-d H:i:s'),
            'check_out' => Carbon::now()->addDays(5)->format('Y-m-d H:i:s'),
            'total_amount' => 200,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'booking_number' => 'TEST456',
        ]);

        $response = $this->actingAs($user)
            ->post(route('booking.request-cancellation', [
                'subdomain' => 'paradise',
                'booking' => $booking->id
            ]));

        $response->assertStatus(302);
        $response->assertSessionHas('success');
        $this->assertStringContainsString('50%', session('success'));
        
        $this->assertEquals('cancelled', $booking->fresh()->status);
    }

    public function test_guest_cannot_cancel_unowned_booking()
    {
        $hotel = Hotel::factory()->create(['subdomain' => 'paradise']);
        $user1 = User::factory()->create(['hotel_id' => $hotel->id]);
        $user2 = User::factory()->create(['hotel_id' => $hotel->id]);

        $booking = Booking::factory()->create([
            'user_id' => $user1->id,
            'hotel_id' => $hotel->id,
            'status' => 'confirmed'
        ]);

        $response = $this->actingAs($user2)
            ->post(route('booking.request-cancellation', [
                'subdomain' => 'paradise',
                'booking' => $booking->id
            ]));

        $response->assertSessionHas('error');
        $this->assertEquals('confirmed', $booking->fresh()->status);
    }
}
