<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Branch;
use App\Models\Room;
use App\Models\RoomVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_minimal()
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_full_booking_flow_from_search_to_success()

    {
        $this->withoutExceptionHandling();

        $hotel = Hotel::create([
            'name' => 'Paradise Hotel',
            'slug' => 'paradise-hotel',
            'subdomain' => 'paradise',
            'is_active' => true,
        ]);

        $branch = Branch::create([
            'hotel_id' => $hotel->id,
            'name' => 'Main Branch',
            'slug' => 'main-branch',
            'is_active' => true,
        ]);

        $room = Room::create([
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'name' => 'Deluxe Suite',
            'slug' => 'deluxe-suite',
            'status' => 1,
            'cleaning_status' => 'clean',
        ]);
        $variant = RoomVariant::factory()->create([
            'room_id' => $room->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'price' => 100,
            'total_inventory' => 5
        ]);

        $user = User::factory()->create(['hotel_id' => $hotel->id]);

        // 2. Search for rooms
        $response = $this->get(route('branch.rooms.index', [
            'subdomain' => 'paradise',
            'branch' => 'main-branch',
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(3)->format('Y-m-d'),
        ]));
        $response->assertStatus(200);

        // 3. View Room Details
        $response = $this->get(route('branch.rooms.show', [
            'subdomain' => 'paradise',
            'branch' => 'main-branch',
            'room' => $room->slug
        ]));
        $response->assertStatus(200);

        // 4. Proceed to Checkout
        $response = $this->actingAs($user)
            ->get(route('branch.booking.checkout', [
                'subdomain' => 'paradise',
                'branch' => 'main-branch',
                'room_variant_id' => $variant->id,
                'check_in' => now()->addDay()->format('Y-m-d'),
                'check_out' => now()->addDays(3)->format('Y-m-d'),
            ]));
        $response->assertStatus(200);

        // 5. Store Booking (Finalize)
        $response = $this->actingAs($user)
            ->post(route('branch.booking.store', [
                'subdomain' => 'paradise',
                'branch' => 'main-branch'
            ]), [
                'room_variant_ids' => [$variant->id],
                'check_in' => now()->addDay()->format('Y-m-d'),
                'check_out' => now()->addDays(3)->format('Y-m-d'),
                'guest_name' => 'John Doe',
                'guest_email' => 'john@example.com',
                'whatsapp_phone' => '+123456789',
            ]);

        // Should redirect to payment page
        $response->assertStatus(302);
        
        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'room_variant_id' => $variant->id,
            'status' => 'pending'
        ]);
    }
}
