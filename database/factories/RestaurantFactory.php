<?php

namespace Database\Factories;

use App\Models\Restaurant;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RestaurantFactory extends Factory
{
    protected $model = Restaurant::class;

    public function definition(): array
    {
        $name = $this->faker->company . ' Dining';
        return [
            'hotel_id' => Hotel::factory(),
            'branch_id' => null,
            'name' => $name,
            'slug' => Str::slug($name),
            'type' => $this->faker->randomElement(['Fine Dining', 'Buffet', 'Cafe', 'Pool Bar']),
            'description' => $this->faker->paragraph,
            'is_active' => true,
        ];
    }
}
