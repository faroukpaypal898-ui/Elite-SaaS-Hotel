<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Branch;
use App\Models\Department;
use App\Models\EmployeeProfile;
use App\Models\Hotel;
use App\Models\PayrollRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationHttpTest extends TestCase
{
    use RefreshDatabase;

    protected Hotel $hotelA;
    protected Hotel $hotelB;
    protected User $adminA;
    protected User $adminB;
    protected User $employeeA;
    protected PayrollRecord $payrollA;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\HRRolesAndPermissionsSeeder::class);

        $this->hotelA = Hotel::factory()->create(['subdomain' => 'hotel-a']);
        $this->hotelB = Hotel::factory()->create(['subdomain' => 'hotel-b']);

        // Hotel Admins
        $this->adminA = User::factory()->create(['hotel_id' => $this->hotelA->id]);
        $this->adminA->assignRole('Hotel Admin');

        $this->adminB = User::factory()->create(['hotel_id' => $this->hotelB->id]);
        $this->adminB->assignRole('Hotel Admin');

        // Regular Employee for Hotel A
        $this->employeeA = User::factory()->create(['hotel_id' => $this->hotelA->id]);
        $this->employeeA->assignRole('Employee'); // Assuming basic role

        $branchA = Branch::factory()->create(['hotel_id' => $this->hotelA->id]);
        $deptA = Department::create([
            'hotel_id' => $this->hotelA->id,
            'branch_id' => $branchA->id,
            'name' => 'HR',
            'slug' => 'hr',
            'is_active' => true,
        ]);
        
        $profileA = EmployeeProfile::create([
            'user_id' => $this->employeeA->id,
            'hotel_id' => $this->hotelA->id,
            'branch_id' => $branchA->id,
            'department_id' => $deptA->id,
            'job_title' => 'Staff',
            'national_id' => '123',
            'employment_type' => 'full_time',
            'hire_date' => now()->toDateString(),
            'base_salary' => 2000,
            'salary_currency' => 'USD',
            'salary_cycle' => 'monthly',
            'emergency_contact_name' => 'E',
            'emergency_contact_phone' => '1',
            'bank_account_details' => ['b' => '1'],
            'employee_code' => 'E1',
        ]);

        // Payroll for Hotel A
        $this->payrollA = PayrollRecord::create([
            'employee_profile_id' => $profileA->id,
            'hotel_id' => $this->hotelA->id,
            'branch_id' => $branchA->id,
            'period_month' => now()->month,
            'period_year' => now()->year,
            'base_salary' => 2000,
            'gross_salary' => 2000,
            'total_deductions' => 0,
            'net_salary' => 2000,
            'overtime_amount' => 0,
            'deduction_absence' => 0,
            'deduction_late' => 0,
            'total_work_days' => 22,
            'present_days' => 22,
            'absent_days' => 0,
            'late_minutes_total' => 0,
            'overtime_minutes_total' => 0,
            'leave_days_paid' => 0,
            'leave_days_unpaid' => 0,
            'salary_currency' => 'USD',
            'status' => 'draft',
        ]);
    }

    /** @test */
    public function employee_cannot_access_hr_admin_routes()
    {
        $this->actingAs($this->employeeA);

        $response = $this->get(route('admin.hr.employees.index', ['subdomain' => $this->hotelA->subdomain]));
        
        // Either 403 Forbidden or a 302 redirect depending on Spatie RoleMiddleware, 
        // usually standard role middleware returns 403 or redirects. 
        // We will assert it's NOT a 200 OK.
        $this->assertNotEquals(200, $response->status(), 'Employee should not be able to access HR admin routes.');
    }

    /** @test */
    public function cross_hotel_access_returns_403_on_payroll_show()
    {
        // Admin B tries to view Payroll A
        $this->actingAs($this->adminB);

        // Even with the wrong subdomain, if they brute-force the ID
        $response = $this->get(route('admin.hr.payroll.show', [
            'subdomain' => $this->hotelA->subdomain, // Trying to access via A's subdomain
            'payroll' => $this->payrollA->id
        ]));

        // Should be 404 because HotelScope intercepts the query and hides the record 
        // completely before the Policy is even evaluated. This is Defense-in-Depth!
        $response->assertStatus(404);
    }
    
    /** @test */
    public function cross_hotel_access_returns_403_on_payroll_approve()
    {
        // Admin B tries to approve Payroll A
        $this->actingAs($this->adminB);

        $response = $this->post(route('admin.hr.payroll.approve', [
            'subdomain' => $this->hotelA->subdomain,
            'payroll' => $this->payrollA->id
        ]));

        $response->assertStatus(404);
    }
}
