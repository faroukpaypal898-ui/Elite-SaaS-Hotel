<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Hotel;
use App\Models\Branch;
use App\Models\Department;
use App\Models\User;
use App\Models\EmployeeProfile;
use Spatie\Permission\Models\Role;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\HRRolesAndPermissionsSeeder::class);
    }

    public function test_can_list_departments()
    {
        $hotel = Hotel::factory()->create(['subdomain' => 'rixos', 'subscription_status' => 'active']);
        $user = User::factory()->create(['hotel_id' => $hotel->id]);
        $user->assignRole('Hotel Admin');

        $branch = Branch::create(['hotel_id' => $hotel->id, 'name' => 'B1', 'slug' => 'b1', 'phone' => '1']);

        $this->actingAs($user);
        $response = $this->get(route('admin.hr.departments.index', ['subdomain' => $hotel->subdomain]));

        $response->assertStatus(200);
        $response->assertSee('Reception');
    }

    public function test_can_create_employee_with_auto_generated_code()
    {
        $hotel = Hotel::factory()->create(['subdomain' => 'rixos', 'subscription_status' => 'active']);
        $userAdmin = User::factory()->create(['hotel_id' => $hotel->id]);
        $userAdmin->assignRole('Hotel Admin');

        $branch = Branch::create(['hotel_id' => $hotel->id, 'name' => 'B1', 'slug' => 'b1', 'phone' => '1']);
        $dept = Department::where('branch_id', $branch->id)->first();

        $this->actingAs($userAdmin);

        $employeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'branch_id' => $branch->id,
            'department_id' => $dept->id,
            'job_title' => 'Manager',
            'national_id' => 'NAT123',
            'employment_type' => 'full_time',
            'hire_date' => now()->format('Y-m-d'),
            'base_salary' => 5000,
            'salary_currency' => 'USD',
            'salary_cycle' => 'monthly',
            'emergency_contact_name' => 'Jane',
            'emergency_contact_phone' => '999',
            'bank_account_details' => ['bank' => 'Test Bank', 'iban' => 'IBAN123'],
        ];

        $response = $this->post(route('admin.hr.employees.store', ['subdomain' => $hotel->subdomain]), $employeeData);

        $response->assertRedirect(route('admin.hr.employees.index', ['subdomain' => $hotel->subdomain]));
        
        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
        
        $user = User::where('email', 'john@example.com')->first();
        $this->assertTrue($user->hasRole('Employee'));

        $profile = EmployeeProfile::where('user_id', $user->id)->first();
        $this->assertNotNull($profile);
        $this->assertNotNull($profile->employee_code);
        $this->assertStringContainsString('EMP-', $profile->employee_code);
        $this->assertNotNull($profile->qr_token);
    }

    public function test_employee_scoping_per_hotel()
    {
        $hotel1 = Hotel::factory()->create(['subdomain' => 'h1', 'subscription_status' => 'active']);
        $hotel2 = Hotel::factory()->create(['subdomain' => 'h2', 'subscription_status' => 'active']);

        $admin1 = User::factory()->create(['hotel_id' => $hotel1->id]);
        $admin1->assignRole('Hotel Admin');

        $branch1 = Branch::create(['hotel_id' => $hotel1->id, 'name' => 'B1', 'slug' => 'b1', 'phone' => '1']);
        $dept1 = Department::where('branch_id', $branch1->id)->first();

        $empUser1 = User::factory()->create(['hotel_id' => $hotel1->id]);
        EmployeeProfile::create([
            'user_id' => $empUser1->id,
            'hotel_id' => $hotel1->id,
            'branch_id' => $branch1->id,
            'department_id' => $dept1->id,
            'job_title' => 'T1',
            'national_id' => '1',
            'employment_type' => 'full_time',
            'hire_date' => now(),
            'base_salary' => 1000,
            'salary_currency' => 'USD',
            'salary_cycle' => 'monthly',
            'emergency_contact_name' => 'C1',
            'emergency_contact_phone' => '1',
            'bank_account_details' => ['bank' => 'B', 'iban' => 'I'],
        ]);

        $this->actingAs($admin1);
        $response = $this->get(route('admin.hr.employees.index', ['subdomain' => $hotel1->subdomain]));
        $response->assertStatus(200);
        $this->assertCount(1, $response->viewData('employees'));

        // Switch to hotel 2
        $admin2 = User::factory()->create(['hotel_id' => $hotel2->id]);
        $admin2->assignRole('Hotel Admin');
        
        $this->actingAs($admin2);
        $response = $this->get(route('admin.hr.employees.index', ['subdomain' => $hotel2->subdomain]));
        $response->assertStatus(200);
        $this->assertCount(0, $response->viewData('employees'));
    }
}
