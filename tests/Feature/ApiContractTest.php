<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class ApiContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_rooms_api_returns_json_contract()
    {
        $hotel = \App\Models\Hotel::factory()->create();
        $user = User::factory()->create(['hotel_id' => $hotel->id]);
        
        Sanctum::actingAs($user, ['*']);

        $response = $this->getJson('/api/v1/rooms');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => []
                 ]);
    }
}
