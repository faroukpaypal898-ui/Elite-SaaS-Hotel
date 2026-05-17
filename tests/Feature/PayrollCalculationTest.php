<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\EmployeeProfile;
use App\Models\Hotel;
use App\Models\AttendanceLog;
use App\Models\Shift;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Services\HR\PayrollCalculator;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollCalculationTest extends TestCase
{
    use RefreshDatabase;

    protected PayrollCalculator $calculator;
    protected Hotel $hotel;
    protected Branch $branch;
    protected EmployeeProfile $employee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\HRRolesAndPermissionsSeeder::class);
        $this->calculator = app(PayrollCalculator::class);

        $this->hotel  = Hotel::factory()->create();
        $this->branch = Branch::factory()->create(['hotel_id' => $this->hotel->id]);

        $this->employee = EmployeeProfile::factory()->create([
            'hotel_id'        => $this->hotel->id,
            'branch_id'       => $this->branch->id,
            'base_salary'     => 3000,
            'salary_currency' => 'USD',
        ]);

        // Assign a shift: Mon–Fri (1-5)
        $shift = Shift::create([
            'hotel_id'               => $this->hotel->id,
            'branch_id'              => $this->branch->id,
            'name'                   => 'Morning',
            'start_time'             => '08:00',
            'end_time'               => '16:00',
            'days_of_week'           => json_encode([1, 2, 3, 4, 5]),
            'break_duration_minutes' => 60,
            'is_active'              => true,
        ]);

        // Attach the shift to the employee with an open-ended effective date
        $this->employee->shifts()->attach($shift->id, [
            'effective_from' => '2000-01-01',
            'effective_to'   => null,
            'is_override'    => false,
            'created_by'     => User::factory()->create(['hotel_id' => $this->hotel->id])->id,
        ]);
    }

    // -------------------------------------------------------------------------
    // TEST 1: Standard month (May 2026 = 31 days, 21 work days Mon-Fri)
    // 1 absence + 60 mins late on a standard month
    // -------------------------------------------------------------------------
    public function test_payroll_calculates_correctly_with_absences_and_lateness()
    {
        $month = 5; $year = 2026; // May 2026: 21 work days (Mon-Fri)
        $totalWorkDays = 21;
        $dailyRate  = 3000 / $totalWorkDays;
        $minuteRate = ($dailyRate / 8) / 60;

        AttendanceLog::create([
            'employee_profile_id' => $this->employee->id,
            'hotel_id'   => $this->hotel->id,
            'branch_id'  => $this->branch->id,
            'attendance_date' => '2026-05-01',
            'status'          => 'absent',
        ]);

        AttendanceLog::create([
            'employee_profile_id' => $this->employee->id,
            'hotel_id'   => $this->hotel->id,
            'branch_id'  => $this->branch->id,
            'attendance_date' => '2026-05-02',
            'status'          => 'late',
            'late_minutes'    => 60,
        ]);

        $result = $this->calculator->calculate($this->employee, $month, $year);

        $expectedDeductionAbsence = $dailyRate;
        $expectedDeductionLate    = 60 * $minuteRate;
        $expectedNet              = round(3000 - $expectedDeductionAbsence - $expectedDeductionLate, 2);

        $this->assertEquals(3000, $result['base_salary']);
        $this->assertEquals(round($expectedDeductionAbsence, 2), $result['deduction_absence'], 'Absence deduction mismatch');
        $this->assertEquals(round($expectedDeductionLate, 2), $result['deduction_late'], 'Late deduction mismatch');
        $this->assertEquals($expectedNet, $result['net_salary'], 'Net salary mismatch');
        $this->assertEquals($totalWorkDays, $result['total_work_days'], 'Work days mismatch');
    }

    // -------------------------------------------------------------------------
    // TEST 2: February 2026 (28 days, 20 work days Mon-Fri)
    // Verifies daily_rate uses actual work days, NOT hardcoded 30
    // -------------------------------------------------------------------------
    public function test_payroll_uses_actual_work_days_in_february()
    {
        $month = 2; $year = 2026; // Feb 2026: 20 work days
        $totalWorkDays = 20;
        $dailyRate = 3000 / $totalWorkDays;

        AttendanceLog::create([
            'employee_profile_id' => $this->employee->id,
            'hotel_id'   => $this->hotel->id,
            'branch_id'  => $this->branch->id,
            'attendance_date' => '2026-02-02',
            'status'          => 'absent',
        ]);

        $result = $this->calculator->calculate($this->employee, $month, $year);

        $this->assertEquals($totalWorkDays, $result['total_work_days'], 'February should have 20 work days');
        $this->assertEquals(round($dailyRate, 2), $result['deduction_absence'], 'Daily rate must be 3000/20 in February, not 3000/30');
    }

    // -------------------------------------------------------------------------
    // TEST 3: Unpaid leave is deducted; paid leave is not
    // -------------------------------------------------------------------------
    public function test_payroll_deducts_unpaid_leave_but_not_paid_leave()
    {
        $month = 5; $year = 2026; // May 2026: 21 work days
        $totalWorkDays = 21;
        $dailyRate = 3000 / $totalWorkDays;

        // Create a PAID approved leave (should not affect deductions)
        LeaveRequest::create([
            'employee_profile_id' => $this->employee->id,
            'hotel_id'   => $this->hotel->id,
            'type'       => 'annual',
            'from_date'  => '2026-05-04',
            'to_date'    => '2026-05-04',
            'total_days' => 1,
            'status'     => 'approved',
            'affects_payroll' => false,
        ]);

        // Create an UNPAID approved leave (should deduct)
        LeaveRequest::create([
            'employee_profile_id' => $this->employee->id,
            'hotel_id'   => $this->hotel->id,
            'type'       => 'unpaid',
            'from_date'  => '2026-05-05',
            'to_date'    => '2026-05-05',
            'total_days' => 1,
            'status'     => 'approved',
            'affects_payroll' => true,
        ]);

        $result = $this->calculator->calculate($this->employee, $month, $year);

        $this->assertEquals(1, $result['leave_days_paid'], 'Paid leave days should be 1');
        $this->assertEquals(1, $result['leave_days_unpaid'], 'Unpaid leave days should be 1');

        // Unpaid leave must show in deductions_other
        $this->assertNotEmpty($result['deductions_other'], 'deductions_other should contain unpaid leave entry');
        $this->assertEquals(round($dailyRate, 2), $result['deductions_other'][0]['amount'], 'Unpaid leave deduction should equal 1 daily rate');

        // Net salary must be reduced by unpaid leave deduction
        $this->assertEquals(round(3000 - ($dailyRate), 2), $result['net_salary']);
    }

    // -------------------------------------------------------------------------
    // TEST 4: Overtime adds to gross salary at 1.5× rate
    // -------------------------------------------------------------------------
    public function test_payroll_adds_overtime_at_1_5x_rate()
    {
        $month = 5; $year = 2026;
        $totalWorkDays = 21;
        $dailyRate  = 3000 / $totalWorkDays;
        $minuteRate = ($dailyRate / 8) / 60;
        $expectedOvertimePay = round(120 * $minuteRate * 1.5, 2);

        AttendanceLog::create([
            'employee_profile_id'  => $this->employee->id,
            'hotel_id'             => $this->hotel->id,
            'branch_id'            => $this->branch->id,
            'attendance_date'      => '2026-05-06',
            'status'               => 'present',
            'overtime_minutes'     => 120,
        ]);

        $result = $this->calculator->calculate($this->employee, $month, $year);

        $this->assertEquals($expectedOvertimePay, $result['overtime_amount'], 'Overtime must be at 1.5× rate');
        $this->assertGreaterThan(3000, $result['gross_salary'], 'Gross salary must exceed base when overtime is present');
        $this->assertEquals(
            round(3000 + $expectedOvertimePay, 2),
            $result['gross_salary'],
            'Gross = base + overtime (no allowances in this test)'
        );
    }

    // -------------------------------------------------------------------------
    // TEST 5: Net salary cannot go below 0
    // -------------------------------------------------------------------------
    public function test_net_salary_cannot_be_negative()
    {
        $month = 5; $year = 2026;

        // Create massive lateness to force negative net
        AttendanceLog::create([
            'employee_profile_id' => $this->employee->id,
            'hotel_id'   => $this->hotel->id,
            'branch_id'  => $this->branch->id,
            'attendance_date' => '2026-05-01',
            'status'          => 'late',
            'late_minutes'    => 99999, // Extreme value
        ]);

        $result = $this->calculator->calculate($this->employee, $month, $year);

        $this->assertGreaterThanOrEqual(0, $result['net_salary'], 'Net salary must never be negative');
    }
}
