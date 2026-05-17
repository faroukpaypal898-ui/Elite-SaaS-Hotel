<?php

namespace App\Services\HR;

use App\Models\LeaveRequest;
use App\Models\EmployeeProfile;
use App\Models\AttendanceLog;
use App\Events\HR\LeaveSubmitted;
use App\Events\HR\LeaveApproved;
use App\Events\HR\LeaveRejected;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LeaveService
{
    /**
     * Submit a new leave request.
     */
    public function submitRequest(EmployeeProfile $employee, array $data)
    {
        $fromDate = Carbon::parse($data['from_date']);
        $toDate = Carbon::parse($data['to_date']);
        
        // Calculate total days (including weekends for now, can be refined)
        $totalDays = $fromDate->diffInDays($toDate) + 1;

        // Check if there's an overlapping request
        $overlap = LeaveRequest::where('employee_profile_id', $employee->id)
            ->where(function ($query) use ($fromDate, $toDate) {
                $query->whereBetween('from_date', [$fromDate, $toDate])
                      ->orWhereBetween('to_date', [$fromDate, $toDate])
                      ->orWhere(function ($q) use ($fromDate, $toDate) {
                          $q->where('from_date', '<=', $fromDate)
                            ->where('to_date', '>=', $toDate);
                      });
            })
            ->whereIn('status', ['pending', 'approved', 'hr_approved', 'dept_approved'])
            ->exists();

        if ($overlap) {
            throw new \Exception("Overlapping leave request already exists.");
        }

        $request = LeaveRequest::create([
            'employee_profile_id' => $employee->id,
            'hotel_id' => $employee->hotel_id,
            'type' => $data['type'],
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'total_days' => $totalDays,
            'reason' => $data['reason'] ?? null,
            'status' => 'pending',
            'affects_payroll' => $data['affects_payroll'] ?? true,
        ]);

        event(new LeaveSubmitted($request));

        return $request;
    }

    /**
     * Approve a leave request at a specific level.
     */
    public function approve(LeaveRequest $request, string $level, int $approverId, string $notes = null)
    {
        return DB::transaction(function () use ($request, $level, $approverId, $notes) {
            switch ($level) {
                case 'dept':
                    $request->update([
                        'status' => 'dept_approved',
                        'dept_manager_id' => $approverId,
                        'dept_approved_at' => now(),
                        'dept_notes' => $notes
                    ]);
                    break;
                case 'hr':
                    $request->update([
                        'status' => 'hr_approved',
                        'hr_manager_id' => $approverId,
                        'hr_approved_at' => now(),
                        'hr_notes' => $notes
                    ]);
                    break;
                case 'admin':
                    $request->update([
                        'status' => 'approved',
                        'admin_id' => $approverId,
                        'admin_approved_at' => now(),
                        'admin_notes' => $notes
                    ]);
                    
                    // Final Approval: Sync with Attendance and Update Balances
                    $this->syncWithAttendance($request);
                    $this->updateEmployeeBalances($request);
                    
                    event(new LeaveApproved($request));
                    break;
            }

            return $request;
        });
    }

    /**
     * Reject a leave request.
     */
    public function reject(LeaveRequest $request, int $rejectorId, string $reason)
    {
        $request->update([
            'status' => 'rejected',
            'rejected_by' => $rejectorId,
            'rejected_at' => now(),
            'rejection_reason' => $reason
        ]);

        event(new LeaveRejected($request));

        return $request;
    }

    /**
     * Sync approved leave with attendance logs.
     * This ensures the employee is not marked absent during their leave.
     */
    protected function syncWithAttendance(LeaveRequest $request)
    {
        $currentDate = $request->from_date->copy();
        $endDate = $request->to_date;

        while ($currentDate <= $endDate) {
            AttendanceLog::updateOrCreate(
                [
                    'employee_profile_id' => $request->employee_profile_id,
                    'attendance_date' => $currentDate->toDateString(),
                ],
                [
                    'hotel_id' => $request->hotel_id,
                    'branch_id' => $request->employee->branch_id,
                    'status' => 'on_leave',
                    'notes' => "Approved Leave: {$request->type} (Request #{$request->id})"
                ]
            );
            $currentDate->addDay();
        }
    }

    /**
     * Update employee leave balances based on the approved request.
     */
    protected function updateEmployeeBalances(LeaveRequest $request)
    {
        $employee = $request->employee;
        
        if ($request->type === 'annual') {
            $employee->decrement('annual_leave_balance', $request->total_days);
        } elseif ($request->type === 'sick') {
            $employee->decrement('sick_leave_balance', $request->total_days);
        }
        // Other types like emergency/unpaid might not affect these specific balances
    }
}
