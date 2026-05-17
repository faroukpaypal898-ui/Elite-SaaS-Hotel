<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EmployeeProfile>
 */
class EmployeeProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'hotel_id' => Hotel::factory(),
            'branch_id' => Branch::factory(),
            'department_id' => Department::factory(),
            'national_id' => $this->faker->numerify('###########'),
            'job_title' => $this->faker->jobTitle(),
            'employment_type' => $this->faker->randomElement(['full_time', 'part_time', 'contract', 'seasonal']),
            'hire_date' => $this->faker->date(),
            'base_salary' => $this->faker->randomFloat(2, 1000, 5000),
            'salary_currency' => 'USD',
            'salary_cycle' => 'monthly',
            'bank_account_details' => ['bank' => 'Test Bank', 'account' => '123456789'],
            'emergency_contact_name' => $this->faker->name(),
            'emergency_contact_phone' => $this->faker->phoneNumber(),
            'employee_code' => 'EMP-' . $this->faker->unique()->numerify('####'),
            'is_active' => true,
        ];
    }
}
