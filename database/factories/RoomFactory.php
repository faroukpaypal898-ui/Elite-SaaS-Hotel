<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Room;

class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        return [
            'hotel_id'   => Hotel::factory(),
            'branch_id'  => null,
            'name'       => $this->faker->word() . ' Room',
            'slug'       => $this->faker->unique()->slug(),
            'description'=> $this->faker->sentence(),
            'status'     => 1,
            'cleaning_status' => 'clean',
        ];
    }

    /** Scope the room to a specific branch. */
    public function forBranch(Branch $branch): static
    {
        return $this->state(fn () => [
            'hotel_id'  => $branch->hotel_id,
            'branch_id' => $branch->id,
        ]);
    }
}
