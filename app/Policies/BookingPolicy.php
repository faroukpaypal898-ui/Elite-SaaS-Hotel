<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BookingPolicy
{
    use HandlesAuthorization;

    /** Super Admin bypasses all checks */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('Super Admin')) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('reservations.view');
    }

    public function view(User $user, Booking $booking): bool
    {
        return $this->canAccessBooking($user, $booking) && $user->can('reservations.view');
    }

    public function create(User $user): bool
    {
        return $user->can('reservations.create');
    }

    public function update(User $user, Booking $booking): bool
    {
        return $this->canAccessBooking($user, $booking) && $user->can('reservations.edit');
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $this->canAccessBooking($user, $booking) && $user->can('reservations.cancel');
    }

    public function check_in(User $user, Booking $booking): bool
    {
        return $this->canAccessBooking($user, $booking) && $user->can('reservations.check_in');
    }

    public function check_out(User $user, Booking $booking): bool
    {
        return $this->canAccessBooking($user, $booking) && $user->can('reservations.check_out');
    }

    /**
     * Shared logic to ensure basic hotel/branch isolation
     */
    private function canAccessBooking(User $user, Booking $booking): bool
    {
        // 1. Must belong to the same hotel
        if ($user->hotel_id !== $booking->hotel_id) {
            return false;
        }

        // 2. If staff is bound to a branch, they can only access that branch's data
        if ($user->branch_id && $user->branch_id !== $booking->branch_id) {
            return false;
        }

        return true;
    }
}
