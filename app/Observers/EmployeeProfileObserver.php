<?php

namespace App\Observers;

use App\Models\EmployeeProfile;
use Illuminate\Support\Str;

class EmployeeProfileObserver
{
    /**
     * Handle the EmployeeProfile "creating" event.
     */
    public function creating(EmployeeProfile $employeeProfile): void
    {
        if (empty($employeeProfile->employee_code)) {
            $employeeProfile->employee_code = $this->generateEmployeeCode($employeeProfile->hotel_id);
        }

        if (empty($employeeProfile->qr_token)) {
            $employeeProfile->qr_token = (string) Str::uuid();
        }
    }

    protected function generateEmployeeCode($hotelId)
    {
        $count = EmployeeProfile::withoutGlobalScope('tenant')
            ->where('hotel_id', $hotelId)
            ->count() + 1;
            
        return 'EMP-' . $hotelId . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Handle the EmployeeProfile "created" event.
     */
    public function created(EmployeeProfile $employeeProfile): void
    {
        //
    }

    /**
     * Handle the EmployeeProfile "updated" event.
     */
    public function updated(EmployeeProfile $employeeProfile): void
    {
        //
    }

    /**
     * Handle the EmployeeProfile "deleted" event.
     */
    public function deleted(EmployeeProfile $employeeProfile): void
    {
        //
    }

    /**
     * Handle the EmployeeProfile "restored" event.
     */
    public function restored(EmployeeProfile $employeeProfile): void
    {
        //
    }

    /**
     * Handle the EmployeeProfile "force deleted" event.
     */
    public function forceDeleted(EmployeeProfile $employeeProfile): void
    {
        //
    }
}
