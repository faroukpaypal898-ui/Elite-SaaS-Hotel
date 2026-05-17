<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Branch;
use App\Models\Restaurant;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestaurantGuestTest extends TestCase
{
    use RefreshDatabase;

    protected $hotel;
    protected $branch;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hotel = Hotel::factory()->create(['subdomain' => 'grand-vienna']);
        $this->branch = Branch::factory()->create(['hotel_id' => $this->hotel->id, 'slug' => 'city-center']);
    }

    /** @test */
    public function guest_can_view_dining_index()
    {
        Restaurant::factory()->create([
            'hotel_id' => $this->hotel->id,
            'is_active' => true,
            'name' => 'The Blue Lagoon'
        ]);

        $response = $this->get('http://grand-vienna.test/dining');

        $response->assertStatus(200);
        $response->assertSee('The Blue Lagoon');
    }

    /** @test */
    public function guest_can_view_restaurant_menu()
    {
        $restaurant = Restaurant::factory()->create([
            'hotel_id' => $this->hotel->id,
            'is_active' => true,
            'name' => 'Fine Dining',
            'slug' => 'fine-dining'
        ]);

        $category = MenuCategory::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Main Courses'
        ]);

        MenuItem::create([
            'menu_category_id' => $category->id,
            'name' => 'Vintage Steak',
            'price' => 50,
            'is_available' => true
        ]);

        $response = $this->get('http://grand-vienna.test/dining/fine-dining');

        $response->assertStatus(200);
        $response->assertSee('Fine Dining');
        $response->assertSee('Main Courses');
        $response->assertSee('Vintage Steak');
    }

    /** @test */
    public function restaurants_are_scoped_by_hotel()
    {
        $hotel2 = Hotel::factory()->create(['subdomain' => 'beach-resort']);
        Restaurant::factory()->create([
            'hotel_id' => $hotel2->id,
            'name' => 'Other Hotel Restaurant',
            'slug' => 'other-restaurant'
        ]);

        $response = $this->get('http://grand-vienna.test/dining');
        $response->assertDontSee('Other Hotel Restaurant');

        $response = $this->get('http://grand-vienna.test/dining/other-restaurant');
        $response->assertStatus(404);
    }

    /** @test */
    public function restaurants_are_scoped_by_branch()
    {
        $branch2 = Branch::factory()->create(['hotel_id' => $this->hotel->id, 'slug' => 'mountain-retreat']);
        
        Restaurant::factory()->create([
            'hotel_id' => $this->hotel->id,
            'branch_id' => $branch2->id,
            'name' => 'Mountain Grill',
            'slug' => 'mountain-grill'
        ]);

        // Access via City Center branch
        $response = $this->get('http://grand-vienna.test/b/city-center/dining');
        $response->assertDontSee('Mountain Grill');

        $response = $this->get('http://grand-vienna.test/b/city-center/dining/mountain-grill');
        $response->assertStatus(404);

        // Access via Mountain branch
        $response = $this->get('http://grand-vienna.test/b/mountain-retreat/dining');
        $response->assertSee('Mountain Grill');
    }

    /** @test */
    public function inactive_restaurants_are_not_visible()
    {
        Restaurant::factory()->create([
            'hotel_id' => $this->hotel->id,
            'is_active' => false,
            'name' => 'Closed Kitchen',
            'slug' => 'closed-kitchen'
        ]);

        $response = $this->get('http://grand-vienna.test/dining');
        $response->assertDontSee('Closed Kitchen');

        $response = $this->get('http://grand-vienna.test/dining/closed-kitchen');
        $response->assertStatus(404);
    }
}
