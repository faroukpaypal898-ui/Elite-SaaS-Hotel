<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomVariantFactory extends Factory
{
    protected $model = RoomVariant::class;

    public function definition(): array
    {
        return [
            'hotel_id'        => Hotel::factory(),
            'room_id'         => Room::factory(),
            'branch_id'       => null,
            'name'            => $this->faker->randomElement(['Standard', 'Deluxe', 'Suite', 'Junior Suite']),
            'price'           => $this->faker->randomFloat(2, 100, 800),
            'total_inventory' => $this->faker->numberBetween(1, 10),
            'status'          => 1,
        ];
    }

    /** Scope the variant to the same branch as a room. */
    public function forBranch(Branch $branch): static
    {
        return $this->state(fn () => [
            'hotel_id'  => $branch->hotel_id,
            'branch_id' => $branch->id,
        ]);
    }
}
