<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SpatiePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_and_permissions_are_created()
    {
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);

        // Check roles exist
        $this->assertDatabaseHas('roles', ['name' => 'admin']);
        $this->assertDatabaseHas('roles', ['name' => 'customer']);
        $this->assertDatabaseHas('roles', ['name' => 'instructor']);
        $this->assertDatabaseHas('roles', ['name' => 'vendor']);

        // Check permissions exist
        $this->assertDatabaseHas('permissions', ['name' => 'manage-users']);
        $this->assertDatabaseHas('permissions', ['name' => 'create-resume']);
        $this->assertDatabaseHas('permissions', ['name' => 'create-courses']);
        $this->assertDatabaseHas('permissions', ['name' => 'post-jobs']);
    }

    public function test_user_can_be_assigned_role()
    {
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);

        $user = User::factory()->create();
        $role = Role::findByName('customer');
        
        $user->assignRole($role);
        
        $this->assertTrue($user->hasRole('customer'));
        $this->assertEquals('customer', $user->getRoleName());
    }

    public function test_demo_users_are_created_with_correct_roles()
    {
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);

        $adminUser = User::where('email', 'wrappernetwork@gmail.com')->first();
        $this->assertNotNull($adminUser);
        $this->assertTrue($adminUser->hasRole('admin'));

        $customerUser = User::where('email', 'customer1@example.com')->first();
        $this->assertNotNull($customerUser);
        $this->assertTrue($customerUser->hasRole('customer'));

        $instructorUser = User::where('email', 'instructor1@example.com')->first();
        $this->assertNotNull($instructorUser);
        $this->assertTrue($instructorUser->hasRole('instructor'));

        $vendorUser = User::where('email', 'vendor1@example.com')->first();
        $this->assertNotNull($vendorUser);
        $this->assertTrue($vendorUser->hasRole('vendor'));
    }
}