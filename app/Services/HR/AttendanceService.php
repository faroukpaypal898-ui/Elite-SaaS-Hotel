<?php

namespace App\Services\HR;

use App\Models\AttendanceLog;
use App\Models\EmployeeProfile;
use App\Models\EmployeeShift;
use App\Events\EmployeeCheckedIn;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Check in an employee
     */
    public function checkIn(EmployeeProfile $employee, string $method = 'manual', ?string $notes = null)
    {
        $today = Carbon::today();
        $now = Carbon::now();

        // Check if already checked in today
        $existing = AttendanceLog::where('employee_profile_id', $employee->id)
            ->where('attendance_date', $today->toDateString())
            ->first();

        if ($existing && $existing->clock_in) {
            throw new \Exception("Employee already checked in today.");
        }

        // Determine expected clock in from shift
        $shift = $this->getActiveShift($employee, $today);
        
        $expectedIn = null;
        $lateMinutes = 0;

        if ($shift) {
            $expectedIn = Carbon::createFromFormat('H:i:s', $shift->start_time);
            $graceThreshold = $expectedIn->copy()->addMinutes(15);

            if ($now->greaterThan($graceThreshold)) {
                $lateMinutes = abs((int) $now->diffInMinutes($expectedIn, false));
            }
        }

        $log = AttendanceLog::updateOrCreate(
            ['employee_profile_id' => $employee->id, 'attendance_date' => $today->toDateString()],
            [
                'hotel_id' => $employee->hotel_id,
                'branch_id' => $employee->branch_id,
                'clock_in' => $now,
                'expected_clock_in' => $shift ? $shift->start_time : null,
                'expected_clock_out' => $shift ? $shift->end_time : null,
                'clock_in_method' => $method,
                'late_minutes' => $lateMinutes,
                'status' => $lateMinutes > 0 ? 'late' : 'present',
                'notes' => $notes
            ]
        );

        event(new EmployeeCheckedIn($log));

        return $log;
    }

    /**
     * Check out an employee
     */
    public function checkOut(EmployeeProfile $employee, string $method = 'manual', ?string $notes = null)
    {
        $today = Carbon::today();
        $now = Carbon::now();

        $log = AttendanceLog::where('employee_profile_id', $employee->id)
            ->where('attendance_date', $today->toDateString())
            ->first();

        if (!$log || !$log->clock_in) {
            throw new \Exception("No check-in record found for today.");
        }

        if ($log->clock_out) {
            throw new \Exception("Employee already checked out today.");
        }

        $earlyDepartureMinutes = 0;
        $overtimeMinutes = 0;

        if ($log->expected_clock_out) {
            $expectedOut = Carbon::createFromFormat('H:i:s', $log->expected_clock_out);
            
            if ($now->lessThan($expectedOut)) {
                $earlyDepartureMinutes = $now->diffInMinutes($expectedOut);
            } elseif ($now->greaterThan($expectedOut)) {
                $overtimeMinutes = $now->diffInMinutes($expectedOut);
            }
        }

        $log->update([
            'clock_out' => $now,
            'clock_out_method' => $method,
            'early_departure_minutes' => $earlyDepartureMinutes,
            'overtime_minutes' => $overtimeMinutes,
            'notes' => $log->notes . ($notes ? "\nCheckout: " . $notes : '')
        ]);

        return $log;
    }

    /**
     * Get active shift for an employee on a specific date
     */
    public function getActiveShift(EmployeeProfile $employee, Carbon $date)
    {
        $dayOfWeek = $date->dayOfWeekIso; // 1 (Mon) - 7 (Sun)

        // Find applicable shift
        $employeeShift = EmployeeShift::where('employee_profile_id', $employee->id)
            ->where('effective_from', '<=', $date->toDateString())
            ->where(function($q) use ($date) {
                $q->whereNull('effective_to')
                  ->orWhere('effective_to', '>=', $date->toDateString());
            })
            ->orderBy('is_override', 'desc')
            ->orderBy('effective_from', 'desc')
            ->orderBy('id', 'desc')
            ->with('shift')
            ->first();

        if (!$employeeShift) {
            return null;
        }

        $shift = $employeeShift->shift;
        
        // Check if shift applies to this day of week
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
