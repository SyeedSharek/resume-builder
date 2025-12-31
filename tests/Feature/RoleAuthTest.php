<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles
        Role::factory()->create(['name' => 'admin']);
        Role::factory()->create(['name' => 'customer']);
        Role::factory()->create(['name' => 'vendor']);
        Role::factory()->create(['name' => 'instructor']);
    }

    public function test_registration_assigns_role()
    {
        $response = $this->post('/user/register', [
            'name' => 'Reg Customer',
            'email' => 'regcustomer@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'customer',
        ]);

        $response->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'email' => 'regcustomer@example.com',
        ]);

        $user = User::where('email', 'regcustomer@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('customer', $user->role->name);
    }

    public function test_admin_route_forbidden_to_non_admin()
    {
        $role = Role::where('name', 'customer')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)->get('/admin');
        $this->assertResponseStatus(403);
    }

    public function test_admin_route_allows_admin()
    {
        $role = Role::where('name', 'admin')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/admin');
        $response->assertStatus(200);
    }
}