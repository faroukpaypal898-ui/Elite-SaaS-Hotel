<?php

namespace App\Console\Commands\HR;

use App\Models\AttendanceLog;
use App\Models\EmployeeProfile;
use App\Services\HR\AttendanceService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MarkAbsent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hr:mark-absent {date? : The date to check for absence (defaults to today)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark employees as absent if they missed their shift';

    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        parent::__construct();
        $this->attendanceService = $attendanceService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dateStr = $this->argument('date') ?? Carbon::today()->toDateString();
        $date = Carbon::parse($dateStr);

        $this->info("Checking absence for {$dateStr}...");

        $employees = EmployeeProfile::where('is_active', true)->get();
        $count = 0;

        foreach ($employees as $employee) {
            // 1. Check if employee had a shift today
            $shift = $this->attendanceService->getActiveShift($employee, $date);
            
            if (!$shift) continue; // No shift, no absence

            // 2. Check if attendance log exists
            $logExists = AttendanceLog::where('employee_profile_id', $employee->id)
                ->where('attendance_date', $dateStr)
                ->exists();

            if (!$logExists) {
                // Mark as absent
                AttendanceLog::create([
                    'employee_profile_id' => $employee->id,
                    'hotel_id' => $employee->hotel_id,
                    'branch_id' => $employee->branch_id,
                    'attendance_date' => $dateStr,
                    'status' => 'absent',
                    'notes' => 'Auto-marked absent by system'
                ]);
                $count++;
            }
        }

        $this->info("Done! Marked {$count} employees as absent.");
    }
}
