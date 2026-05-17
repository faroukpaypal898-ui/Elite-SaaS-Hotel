<?php

namespace App\Services\HR;

use App\Models\Shift;
use App\Models\EmployeeProfile;
use App\Models\EmployeeShift;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ShiftScheduler
{
    /**
     * Assign a shift to an employee
     */
    public function assignShift(EmployeeProfile $employee, Shift $shift, Carbon $from, ?Carbon $to = null, bool $isOverride = false, ?string $reason = null)
    {
        return EmployeeShift::create([
            'employee_profile_id' => $employee->id,
            'shift_id' => $shift->id,
            'effective_from' => $from->toDateString(),
            'effective_to' => $to ? $to->toDateString() : null,
            'is_override' => $isOverride,
            'override_reason' => $reason,
            'created_by' => auth()->id()
        ]);
    }

    /**
     * Get the schedule for a department for a specific period
     */
    public function getDepartmentSchedule(int $departmentId, Carbon $startDate, Carbon $endDate)
    {
        $employees = EmployeeProfile::where('department_id', $departmentId)
            ->with(['user', 'employeeShifts.shift'])
            ->get();

        $schedule = [];
        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            $dateStr = $currentDate->toDateString();
            $dayOfWeek = $currentDate->dayOfWeekIso;

            foreach ($employees as $employee) {
                $activeShift = $this->getActiveShiftForDate($employee, $currentDate);
                
                if ($activeShift) {
                    $schedule[$dateStr][$employee->id] = [
                        'employee_name' => $employee->user->name,
                        'shift_name' => $activeShift->name,
                        'start_time' => $activeShift->start_time,
                        'end_time' => $activeShift->end_time,
                        'color' => $activeShift->color
                    ];
                }
            }
            $currentDate->addDay();
        }

        return $schedule;
    }

    private function getActiveShiftForDate(EmployeeProfile $employee, Carbon $date)
    {
        $dayOfWeek = $date->dayOfWeekIso;

        $employeeShift = $employee->employeeShifts
            ->where('effective_from', '<=', $date->toDateString())
            ->filter(function($es) use ($date) {
                return is_null($es->effective_to) || $es->effective_to >= $date->toDateString();
            })
            ->sortByDesc('is_override')
            ->sortByDesc('effective_from')
            ->sortByDesc('id')
            ->first();

        if (!$employeeShift) return null;

        $shift = $employeeShift->shift;
        $days = is_string($shift->days_of_week) ? json_decode($shift->days_of_week, true) : $shift->days_of_week;
        
        $dayMap = ['monday' => 1, 'tuesday' => 2, 'wednesday' => 3, 'thursday' => 4, 'friday' => 5, 'saturday' => 6, 'sunday' => 7];
        $normalizedDays = array_map(function($d) use ($dayMap) {
            return is_numeric($d) ? (int)$d : ($dayMap[strtolower($d)] ?? $d);
        }, $days ?? []);

        if (in_array($dayOfWeek, $normalizedDays)) {
            return $shift;
        }

        return null;
    }
}
