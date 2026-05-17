<?php

namespace Database\Factories;

use App\Models\Hotel;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Department>
 */
class DepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->randomElement(['Front Office', 'Housekeeping', 'Food & Beverage', 'Engineering', 'Security', 'Sales & Marketing', 'Human Resources', 'Finance', 'IT']);
        return [
            'hotel_id' => Hotel::factory(),
            'branch_id' => Branch::factory(),
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'description' => $this->faker->sentence(),
            'is_active' => true,
        ];
    }
}
