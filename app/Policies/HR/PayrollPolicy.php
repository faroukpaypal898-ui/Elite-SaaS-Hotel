<?php

namespace App\Policies\HR;

use App\Models\PayrollRecord;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PayrollPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('Super Admin')) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['Hotel Admin', 'Department Manager']);
    }

    public function view(User $user, PayrollRecord $payroll): bool
    {
        return $user->hotel_id === $payroll->hotel_id;
    }

    public function approve(User $user, PayrollRecord $payroll): bool
    {
        return $user->hotel_id === $payroll->hotel_id
            && $user->hasRole('Hotel Admin');
    }

    public function generate(User $user): bool
    {
        return $user->hasRole('Hotel Admin');
    }
}
