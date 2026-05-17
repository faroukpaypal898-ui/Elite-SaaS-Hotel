<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Department;
use App\Models\EmployeeProfile;
use App\Models\Hotel;
use App\Models\Shift;
use App\Models\User;
use App\Models\AttendanceLog;
use App\Models\Notification;
use App\Services\HR\AttendanceService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceLogTest extends TestCase
{
    use RefreshDatabase;

    protected $attendanceService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->attendanceService = app(AttendanceService::class);
    }

    public function test_employee_can_check_in_on_time()
    {
        $hotel = Hotel::factory()->create();
        $branch = Branch::factory()->create(['hotel_id' => $hotel->id]);
        $dept = Department::factory()->create(['hotel_id' => $hotel->id]);
        
        $user = User::factory()->create(['hotel_id' => $hotel->id]);
        $employee = EmployeeProfile::factory()->create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'department_id' => $dept->id
        ]);

        // Create a shift for today
        $shift = Shift::create([
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'name' => 'Morning Shift',
            'start_time' => '08:00:00',
            'end_time' => '16:00:00',
            'days_of_week' => [1, 2, 3, 4, 5, 6, 7], // Every day
            'break_duration_minutes' => 60
        ]);

        $employee->shifts()->attach($shift->id, [
            'effective_from' => Carbon::today()->subDays(1),
            'created_by' => $user->id
        ]);

        $this->actingAs($user);

        // Mock time to 08:05 (within grace period)
        Carbon::setTestNow(Carbon::today()->setHour(8)->setMinute(5));

        $log = $this->attendanceService->checkIn($employee, 'pin');

        $this->assertEquals('present', $log->status);
        $this->assertEquals(0, $log->late_minutes);
        $this->assertDatabaseHas('attendance_logs', [
            'employee_profile_id' => $employee->id,
            'status' => 'present'
        ]);
    }

    public function test_employee_marked_late_if_after_grace_period()
    {
        $hotel = Hotel::factory()->create();
        $branch = Branch::factory()->create(['hotel_id' => $hotel->id]);
        
        $user = User::factory()->create(['hotel_id' => $hotel->id]);
        $employee = EmployeeProfile::factory()->create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id
        ]);

        $shift = Shift::create([
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'name' => 'Morning Shift',
            'start_time' => '08:00:00',
            'end_time' => '16:00:00',
            'days_of_week' => [1, 2, 3, 4, 5, 6, 7]
        ]);

        $employee->shifts()->attach($shift->id, [
            'effective_from' => Carbon::today()->subDays(1),
            'created_by' => $user->id
        ]);

        $this->actingAs($user);

        // Mock time to 08:30 (30 mins late)
        Carbon::setTestNow(Carbon::today()->setHour(8)->setMinute(30));

        $log = $this->attendanceService->checkIn($employee, 'pin');

        $this->assertEquals('late', $log->status);
        $this->assertEquals(30, $log->late_minutes);
        
        // Verify notification was created
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $user->id,
            'notifiable_type' => User::class,
        ]);
    }

    public function test_mark_absent_command()
    {
        $hotel = Hotel::factory()->create();
        $branch = Branch::factory()->create(['hotel_id' => $hotel->id]);
        $user = User::factory()->create(['hotel_id' => $hotel->id]);
        $employee = EmployeeProfile::factory()->create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'is_active' => true
        ]);

        $shift = Shift::create([
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'name' => 'Morning Shift',
            'start_time' => '08:00:00',
            'end_time' => '16:00:00',
            'days_of_week' => [Carbon::today()->dayOfWeekIso]
        ]);

        $employee->shifts()->attach($shift->id, [
            'effective_from' => Carbon::today()->subDays(1),
            'created_by' => $user->id
        ]);

        // No attendance log created
        
        $this->artisan('hr:mark-absent')
             ->expectsOutput("Checking absence for " . Carbon::today()->toDateString() . "...")
             ->expectsOutput("Done! Marked 1 employees as absent.")
             ->assertExitCode(0);

        $this->assertDatabaseHas('attendance_logs', [
            'employee_profile_id' => $employee->id,
            'status' => 'absent'
        ]);
    }
}
