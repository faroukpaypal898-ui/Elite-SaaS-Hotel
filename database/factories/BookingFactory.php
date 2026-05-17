<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Hotel;
use App\Models\RoomVariant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        $checkIn  = $this->faker->dateTimeBetween('+1 day', '+1 month');
        $checkOut = (clone $checkIn)->modify('+' . rand(1, 7) . ' days');

        return [
            'booking_number'  => 'BK-' . strtoupper($this->faker->unique()->bothify('######')),
            'hotel_id'        => Hotel::factory(),
            'branch_id'       => null,
            'user_id'         => User::factory(),
            'room_variant_id' => RoomVariant::factory(),
            'check_in'        => $checkIn->format('Y-m-d'),
            'check_out'       => $checkOut->format('Y-m-d'),
            'status'          => 'confirmed',
            'payment_status'  => 'paid',
            'total_amount'    => $this->faker->randomFloat(2, 200, 5000),
            'guest_name'      => $this->faker->name(),
            'guest_email'     => $this->faker->safeEmail(),
        ];
    }

    /** Create a pending booking (payment not yet received). */
    public function pending(): static
    {
        return $this->state(fn () => [
            'status'         => 'pending',
            'payment_status' => 'pending',
        ]);
    }

    /** Scope booking to a specific branch. */
    public function forBranch(Branch $branch): static
    {
        return $this->state(fn () => [
            'hotel_id'  => $branch->hotel_id,
            'branch_id' => $branch->id,
        ]);
    }
}
