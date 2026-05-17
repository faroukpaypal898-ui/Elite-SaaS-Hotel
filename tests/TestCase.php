<?php

namespace Tests;

use App\Models\Branch;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // ── Role Seeding ───────────────────────────────────────────────────────

    /**
     * Seed the minimum roles required for authorization tests.
     * Call this in setUp() or inside the individual test before role assignment.
     */
    protected function seedRoles(): void
    {
        $roles = [
            'Super Admin', 'Hotel Admin', 'Branch Manager',
            'Receptionist', 'Housekeeper', 'Maintenance', 'Accountant',
        ];

        foreach ($roles as $role) {
            \Spatie\Permission\Models\Role::firstOrCreate([
                'name'       => $role,
                'guard_name' => 'web',
            ]);
        }
    }

    // ── Tenant Context Helpers ─────────────────────────────────────────────

    /**
     * Inject a Hotel as the active tenant into the service container.
     * Simulates TenantMiddleware resolving the hotel from the subdomain.
     */
    protected function withTenantContext(Hotel $hotel): static
    {
        app()->instance('tenant', $hotel);
        return $this;
    }

    /**
     * Inject a Branch as the active branch into the service container.
     * Simulates ResolveBranch middleware on guest branch routes.
     */
    protected function withBranchContext(Branch $branch): static
    {
        app()->instance('tenant', $branch->hotel);
        app()->instance('branch', $branch);
        return $this;
    }

    /**
     * Clear any active branch context from the service container.
     * Use between test cases that switch contexts.
     */
    protected function clearBranchContext(): static
    {
        if (app()->bound('branch')) {
            app()->forgetInstance('branch');
        }
        return $this;
    }

    // ── Authenticated Actor Helpers ────────────────────────────────────────

    /**
     * Create and authenticate a Hotel Admin for the given hotel.
     */
    protected function actingAsHotelAdmin(Hotel $hotel): User
    {
        $this->seedRoles();

        $admin = User::factory()->create(['hotel_id' => $hotel->id]);
        $admin->assignRole('Hotel Admin');

        $this->actingAs($admin);
        $this->withTenantContext($hotel);

        return $admin;
    }

    /**
     * Create and authenticate a Branch Manager for the given branch.
     */
    protected function actingAsBranchManager(Branch $branch): User
    {
        $this->seedRoles();

        $manager = User::factory()->create([
            'hotel_id'  => $branch->hotel_id,
            'branch_id' => $branch->id,
        ]);
        $manager->assignRole('Branch Manager');

        $this->actingAs($manager);
        $this->withBranchContext($branch);

        return $manager;
    }

    /**
     * Create and authenticate a guest user (no admin role).
     */
    public function actingAsGuestUser(Hotel $hotel): User
    {
        $guest = User::factory()->create(['hotel_id' => $hotel->id]);
        $this->actingAs($guest);
        $this->withTenantContext($hotel);
        return $guest;
    }

    // ── Subdomain Request Helpers ──────────────────────────────────────────

    /**
     * Make a GET request simulating the hotel's subdomain.
     */
    protected function getAsHotel(Hotel $hotel, string $uri): \Illuminate\Testing\TestResponse
    {
        return $this->get($uri, ['HTTP_HOST' => $hotel->subdomain . '.localhost']);
    }

    /**
     * Make a GET request simulating a branch sub-path.
     */
    protected function getAsBranch(Hotel $hotel, Branch $branch, string $uri): \Illuminate\Testing\TestResponse
    {
        return $this->withBranchContext($branch)->get($uri, [
            'HTTP_HOST' => $hotel->subdomain . '.localhost',
        ]);
    }
}
