<?php

namespace App\Policies\HR;

use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LeavePolicy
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
        return $user->hasRole(['Hotel Admin', 'HR Manager', 'Department Manager']);
    }

    public function view(User $user, LeaveRequest $leave): bool
    {
        // Use hotel_id directly on leave request to avoid N+1 and null employee issues
        return $user->hotel_id === $leave->hotel_id;
    }

    public function approve(User $user, LeaveRequest $leave, string $level = null): bool
    {
        if ($user->hotel_id !== $leave->hotel_id) {
            return false;
        }

        // Hotel Admin can always approve at any level
        if ($user->hasRole('Hotel Admin')) {
            return true;
        }

        // If level is not specified, check if user can approve at any current valid level
        if (!$level) {
            if ($user->hasRole('HR Manager')) return true;
            if ($user->hasRole('Department Manager') && $user->department_id === $leave->employee->department_id) return true;
            return false;
        }

        switch ($level) {
            case 'dept':
                // Department manager can only approve if it's pending
                return $user->hasRole('Department Manager') 
                    && $user->department_id === $leave->employee->department_id
                    && $leave->status === 'pending';

            case 'hr':
                // HR manager can approve if it's pending (skipping dept) or dept_approved
                return $user->hasRole('HR Manager') 
                    && in_array($leave->status, ['pending', 'dept_approved']);

            case 'admin':
                // Only Hotel Admin (handled above) can do final approval
                // But we can double check status here
                return $user->hasRole('Hotel Admin') && $leave->status === 'hr_approved';

            default:
                return false;
        }
    }

    public function reject(User $user, LeaveRequest $leave): bool
    {
        if ($user->hotel_id !== $leave->hotel_id) {
            return false;
        }

        // Hotel Admin can always reject
        if ($user->hasRole('Hotel Admin')) {
            return true;
        }

        // HR Manager can reject if it's pending or dept_approved
        if ($user->hasRole('HR Manager') && in_array($leave->status, ['pending', 'dept_approved'])) {
            return true;
        }

        // Dept Manager can only reject if it's pending
        if ($user->hasRole('Department Manager') && $user->department_id === $leave->employee->department_id && $leave->status === 'pending') {
            return true;
        }

        return false;
    }
}
