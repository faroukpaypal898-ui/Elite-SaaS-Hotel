<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Branch;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_access_another_hotels_dashboard()
    {
        $this->seedRoles();
        $hotelA = Hotel::factory()->create(['subdomain' => 'hotel-a']);
        $hotelB = Hotel::factory()->create(['subdomain' => 'hotel-b']);

        $adminA = User::factory()->create([
            'hotel_id' => $hotelA->id,
        ]);
        $adminA->assignRole('Hotel Admin');

        // Try to access Hotel B dashboard with Admin A
        $response = $this->actingAs($adminA)
            ->get(route('admin.dashboard', ['subdomain' => 'hotel-b']));

        // It should abort or redirect depending on how the middleware handles it.
        // Usually it redirects to home or 403.
        $response->assertStatus(403);
    }

    public function test_branch_scope_isolates_rooms()
    {
        $hotel = Hotel::factory()->create(['subdomain' => 'my-hotel']);
        $branch1 = Branch::factory()->create(['hotel_id' => $hotel->id, 'slug' => 'branch-1']);
        $branch2 = Branch::factory()->create(['hotel_id' => $hotel->id, 'slug' => 'branch-2']);

        $room1 = Room::factory()->create(['hotel_id' => $hotel->id, 'branch_id' => $branch1->id]);
        $room2 = Room::factory()->create(['hotel_id' => $hotel->id, 'branch_id' => $branch2->id]);

        // Mock branch 1 context
        app()->instance('branch', $branch1);

        $rooms = Room::all();
        $this->assertCount(1, $rooms);
        $this->assertEquals($room1->id, $rooms->first()->id);
    }

    public function test_guest_cannot_book_room_from_another_branch()
    {
        $hotel = Hotel::factory()->create(['subdomain' => 'my-hotel']);
        $branch1 = Branch::factory()->create(['hotel_id' => $hotel->id, 'slug' => 'branch-1']);
        $branch2 = Branch::factory()->create(['hotel_id' => $hotel->id, 'slug' => 'branch-2']);

        $roomFromBranch2 = Room::factory()->create(['hotel_id' => $hotel->id, 'branch_id' => $branch2->id]);
        $variant = $roomFromBranch2->variants()->create([
            'name' => 'Std', 
            'price' => 100,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch2->id
        ]);

        $user = User::factory()->create(['hotel_id' => $hotel->id]);

        // Try to book a room from branch 2 while on branch 1 site
        $response = $this->actingAs($user)
            ->post(route('branch.booking.store', [
                'subdomain' => 'my-hotel',
                'branch' => 'branch-1'
            ]), [
                'room_variant_id' => $variant->id,
                'check_in' => now()->addDays(1)->format('Y-m-d'),
                'check_out' => now()->addDays(3)->format('Y-m-d'),
                'guest_name' => 'Test Guest',
                'guest_email' => 'guest@test.com',
            ]);

        // Expect redirect back with error because variant doesn't exist in this branch's scope
        $response->assertStatus(302);
        $response->assertSessionHas('error');
    }
}
