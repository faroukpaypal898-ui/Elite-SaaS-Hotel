<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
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
        return $user->can('users.view');
    }

    public function view(User $user, User $model): bool
    {
        return $this->canAccessUser($user, $model) && $user->can('users.view');
    }

    public function create(User $user): bool
    {
        return $user->can('users.invite');
    }

    public function update(User $user, User $model): bool
    {
        // Users can always update their own profile? 
        // For staff management, we check if they belong to the same branch/hotel.
        if ($user->id === $model->id) {
            return true;
        }

        return $this->canAccessUser($user, $model) && $user->can('users.invite'); // Using invite as 'manage'
    }

    public function delete(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return false; // Cannot delete self
        }

        return $this->canAccessUser($user, $model) && $user->can('users.deactivate');
    }

    /**
     * Shared logic to ensure basic hotel/branch isolation
     */
    private function canAccessUser(User $user, User $model): bool
    {
        // 1. Must belong to the same hotel
        if ($user->hotel_id !== $model->hotel_id) {
            return false;
        }

        // 2. If staff is bound to a branch, they can only access users in that branch
        // Note: Guests might not have a branch_id. If model has no branch, it's global to the hotel.
        if ($user->branch_id && $model->branch_id && $user->branch_id !== $model->branch_id) {
            return false;
        }

        return true;
    }
}
