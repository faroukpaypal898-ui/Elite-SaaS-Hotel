<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Hotel;
use App\Models\Branch;
use App\Models\Department;
use App\Models\EmployeeProfile;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class HRDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_tables_and_seeders()
    {
        // Run seeders
        $this->seed(\Database\Seeders\HRRolesAndPermissionsSeeder::class);
        
        // Verify roles exist
        $this->assertTrue(Role::where('name', 'Human Resources Manager')->exists());
        $this->assertTrue(Role::where('name', 'Department Manager')->exists());
        $this->assertTrue(Role::where('name', 'Finance Manager')->exists());
        $this->assertTrue(Role::where('name', 'Employee')->exists());
        
        // Verify permissions
        $this->assertTrue(Permission::where('name', 'manage employees')->exists());
        $this->assertTrue(Permission::where('name', 'approve payroll')->exists());
    }

    public function test_branch_observer_seeds_departments()
    {
        $hotel = Hotel::factory()->create();
        
        // Creating a branch should trigger DepartmentSeeder via BranchObserver
        $branch = Branch::create([
            'hotel_id' => $hotel->id,
            'name' => 'Test Branch',
            'slug' => 'test-branch',
            'city' => 'Test City',
            'address' => 'Test Address',
            'phone' => '123456789',
            'is_active' => true,
        ]);

        // Verify 9 departments were created
        $this->assertEquals(9, Department::where('branch_id', $branch->id)->count());
        $this->assertDatabaseHas('departments', [
            'branch_id' => $branch->id,
            'name' => 'Reception'
        ]);
    }

    public function test_hr_multi_tenancy_scoping()
    {
        $hotel1 = Hotel::factory()->create();
        $hotel2 = Hotel::factory()->create();

        $branch1 = Branch::create([
            'hotel_id' => $hotel1->id,
            'name' => 'Branch 1',
            'slug' => 'branch-1',
            'phone' => '1',
        ]);

        $branch2 = Branch::create([
            'hotel_id' => $hotel2->id,
            'name' => 'Branch 2',
            'slug' => 'branch-2',
            'phone' => '2',
        ]);

        // Departments should be scoped by hotel_id via HotelScope
        
        // Authenticate as hotel 1 user
        $user1 = User::factory()->create(['hotel_id' => $hotel1->id]);
        $this->actingAs($user1);
        
        $this->assertEquals(9, Department::count()); // Should only see hotel 1's departments
        
        // Authenticate as hotel 2 user
        $user2 = User::factory()->create(['hotel_id' => $hotel2->id]);
        $this->actingAs($user2);
        
        $this->assertEquals(9, Department::count()); // Should only see hotel 2's departments
    }

    public function test_employee_profile_encryption_and_relations()
    {
        $hotel = Hotel::factory()->create();
        $branch = Branch::create(['hotel_id' => $hotel->id, 'name' => 'B1', 'slug' => 'b1', 'phone' => '1']);
        $dept = Department::where('branch_id', $branch->id)->first();
        $user = User::factory()->create(['hotel_id' => $hotel->id]);

        $profile = EmployeeProfile::create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'branch_id' => $branch->id,
            'department_id' => $dept->id,
            'national_id' => '123456789', // Should be encrypted
            'job_title' => 'Receptionist',
            'employment_type' => 'full_time',
            'hire_date' => now(),
            'base_salary' => 5000,
            'salary_currency' => 'USD',
            'salary_cycle' => 'monthly',
            'bank_account_details' => ['iban' => 'US123', 'bank' => 'Test Bank'], // Should be encrypted JSON
            'emergency_contact_name' => 'Contact',
            'emergency_contact_phone' => '999',
            'employee_code' => 'EMP-001',
        ]);

        $this->actingAs($user);
        
        $found = EmployeeProfile::first();
        $this->assertEquals('123456789', $found->national_id);
        $this->assertEquals('US123', $found->bank_account_details['iban']);
        
        // Verify relation
        $this->assertEquals($user->id, $found->user->id);
    }
}
