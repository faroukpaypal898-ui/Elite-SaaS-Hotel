<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Department;
use App\Models\EmployeeProfile;
use App\Models\Hotel;
use App\Models\User;
use App\Models\LeaveRequest;
use App\Models\AttendanceLog;
use App\Services\HR\LeaveService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $leaveService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->leaveService = app(LeaveService::class);
    }

    public function test_employee_can_submit_leave_request()
    {
        $hotel = Hotel::factory()->create();
        $user = User::factory()->create(['hotel_id' => $hotel->id]);
        $employee = EmployeeProfile::factory()->create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id
        ]);

        $this->actingAs($user);

        $data = [
            'type' => 'annual',
            'from_date' => Carbon::tomorrow()->toDateString(),
            'to_date' => Carbon::tomorrow()->addDays(2)->toDateString(),
            'reason' => 'Family vacation'
        ];

        $request = $this->leaveService->submitRequest($employee, $data);

        $this->assertEquals('pending', $request->status);
        $this->assertEquals(3, $request->total_days);
        $this->assertDatabaseHas('leave_requests', [
            'employee_profile_id' => $employee->id,
            'reason' => 'Family vacation'
        ]);
    }

    public function test_overlapping_leave_requests_are_rejected()
    {
        $hotel = Hotel::factory()->create();
        $user = User::factory()->create(['hotel_id' => $hotel->id]);
        $employee = EmployeeProfile::factory()->create(['user_id' => $user->id, 'hotel_id' => $hotel->id]);

        $this->leaveService->submitRequest($employee, [
            'type' => 'annual',
            'from_date' => '2026-05-01',
            'to_date' => '2026-05-05'
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Overlapping leave request already exists.");

        $this->leaveService->submitRequest($employee, [
            'type' => 'sick',
            'from_date' => '2026-05-03',
            'to_date' => '2026-05-07'
        ]);
    }

    public function test_full_approval_cycle_syncs_with_attendance()
    {
        $hotel = Hotel::factory()->create();
        $branch = Branch::factory()->create(['hotel_id' => $hotel->id]);
        $manager = User::factory()->create(['hotel_id' => $hotel->id]);
        $employee = EmployeeProfile::factory()->create([
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id
        ]);

        $request = $this->leaveService->submitRequest($employee, [
            'type' => 'annual',
            'from_date' => '2026-06-01',
            'to_date' => '2026-06-02'
        ]);

        // 1. Dept Approval
        $this->leaveService->approve($request, 'dept', $manager->id, 'Looks good');
        $this->assertEquals('dept_approved', $request->fresh()->status);

        // 2. HR Approval
        $this->leaveService->approve($request, 'hr', $manager->id, 'HR verified');
        $this->assertEquals('hr_approved', $request->fresh()->status);

        // 3. Final Approval
        $this->leaveService->approve($request, 'admin', $manager->id, 'Final OK');
        $this->assertEquals('approved', $request->fresh()->status);

        // Verify Attendance Logs
        $this->assertDatabaseHas('attendance_logs', [
            'employee_profile_id' => $employee->id,
            'attendance_date' => '2026-06-01 00:00:00',
            'status' => 'on_leave'
        ]);
        $this->assertDatabaseHas('attendance_logs', [
            'employee_profile_id' => $employee->id,
            'attendance_date' => '2026-06-02 00:00:00',
            'status' => 'on_leave'
        ]);
    }
}
