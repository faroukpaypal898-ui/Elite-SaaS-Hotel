<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Branch;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifies BranchScope correctly isolates data when app('branch')
 * is bound (as ResolveBranch middleware does on /b/{slug} routes).
 */
class BranchIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_booking_scope_filters_by_active_branch(): void
    {
        $hotel = Hotel::factory()->create();

        $branchA = Branch::factory()->for($hotel)->create(['slug' => 'cairo']);
        $branchB = Branch::factory()->for($hotel)->create(['slug' => 'sharm']);

        $room = Room::factory()->create(['hotel_id' => $hotel->id, 'branch_id' => $branchA->id]);
        $variantA = RoomVariant::factory()->create([
            'room_id' => $room->id, 'hotel_id' => $hotel->id, 'branch_id' => $branchA->id,
        ]);
        $variantB = RoomVariant::factory()->create([
            'room_id' => $room->id, 'hotel_id' => $hotel->id, 'branch_id' => $branchB->id,
        ]);

        $user = User::factory()->create(['hotel_id' => $hotel->id]);

        Booking::factory()->count(3)->create([
            'hotel_id' => $hotel->id, 'branch_id' => $branchA->id,
            'user_id' => $user->id, 'room_variant_id' => $variantA->id,
        ]);
        Booking::factory()->count(2)->create([
            'hotel_id' => $hotel->id, 'branch_id' => $branchB->id,
            'user_id' => $user->id, 'room_variant_id' => $variantB->id,
        ]);

        // Without branch context: hotel-level — sees both (still scoped by HotelScope if any tenant bound).
        $this->assertGreaterThanOrEqual(5, Booking::withoutGlobalScopes()->count());

        // Bind branch A → only A bookings visible.
        app()->instance('branch', $branchA);
        $this->assertSame(3, Booking::count());

        // Switch to branch B → only B bookings visible.
        app()->instance('branch', $branchB);
        $this->assertSame(2, Booking::count());

        // Cleanup.
        app()->forgetInstance('branch');
    }

    public function test_room_variant_scope_filters_by_active_branch(): void
    {
        $hotel = Hotel::factory()->create();
        $branchA = Branch::factory()->for($hotel)->create();
        $branchB = Branch::factory()->for($hotel)->create();
        $room = Room::factory()->create(['hotel_id' => $hotel->id, 'branch_id' => $branchA->id]);

        RoomVariant::factory()->count(2)->create([
            'room_id' => $room->id, 'hotel_id' => $hotel->id, 'branch_id' => $branchA->id,
        ]);
        RoomVariant::factory()->count(4)->create([
            'room_id' => $room->id, 'hotel_id' => $hotel->id, 'branch_id' => $branchB->id,
        ]);

        app()->instance('branch', $branchA);
        $this->assertSame(2, RoomVariant::count());

        app()->instance('branch', $branchB);
        $this->assertSame(4, RoomVariant::count());

        app()->forgetInstance('branch');
    }
}
