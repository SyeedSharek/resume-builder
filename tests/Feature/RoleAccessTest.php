<?php
namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_are_seeded_and_one_user_per_role_exists()
    {
        // Seed roles and users
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $this->seed(\Database\Seeders\UserSeeder::class);

        $roles = Role::pluck('name')->sort()->values()->toArray();
        $this->assertEqualsCanonicalizing(['admin', 'customer', 'vendor', 'instructor'], $roles);

        // One user per role seeded by UserSeeder emails
        $this->assertDatabaseHas('users', ['email' => 'wrappernetwork@gmail.com']);
        $this->assertDatabaseHas('users', ['email' => 'customer@example.com']);
        $this->assertDatabaseHas('users', ['email' => 'vendor@example.com']);
        $this->assertDatabaseHas('users', ['email' => 'instructor@example.com']);
    }

    public function test_login_redirects_to_correct_dashboard_for_each_role()
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $this->seed(\Database\Seeders\UserSeeder::class);

        $credentialsByRole = [
            'wrappernetwork@gmail.com' => '/admin',
            'customer@example.com'     => '/customer/dashboard',
            'vendor@example.com'       => '/vendor/dashboard',
            'instructor@example.com'   => '/instructor/dashboard',
        ];

        foreach ($credentialsByRole as $email => $expectedPath) {
            // Post login
            $response = $this->post('/user/login', [
                'email'    => $email,
                'password' => 'password',
            ]);

            $response->assertStatus(302);
            $response->assertRedirect($expectedPath);

            // Logout to reset auth for next iteration
            $this->post('/logout');
        }
    }

    public function test_guest_cannot_access_protected_routes_and_is_redirected_to_login()
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');

        $response = $this->get('/customer/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/vendor/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/instructor/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_users_cannot_access_routes_of_another_role()
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $this->seed(\Database\Seeders\UserSeeder::class);

        $admin      = User::where('email', 'wrappernetwork@gmail.com')->first();
        $customer   = User::where('email', 'customer@example.com')->first();
        $vendor     = User::where('email', 'vendor@example.com')->first();
        $instructor = User::where('email', 'instructor@example.com')->first();

        // Admin should be forbidden from customer/vendor/instructor routes
        $this->actingAs($admin)->get('/customer/dashboard')->assertStatus(403);
        $this->actingAs($admin)->get('/vendor/dashboard')->assertStatus(403);
        $this->actingAs($admin)->get('/instructor/dashboard')->assertStatus(403);

        // Customer cannot access admin/vendor/instructor
        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($customer)->get('/vendor/dashboard')->assertStatus(403);
        $this->actingAs($customer)->get('/instructor/dashboard')->assertStatus(403);

        // Vendor cannot access admin/customer/instructor
        $this->actingAs($vendor)->get('/admin')->assertStatus(403);
        $this->actingAs($vendor)->get('/customer/dashboard')->assertStatus(403);
        $this->actingAs($vendor)->get('/instructor/dashboard')->assertStatus(403);

        // instructor cannot access admin/customer/vendor
        $this->actingAs($instructor)->get('/admin')->assertStatus(403);
        $this->actingAs($instructor)->get('/customer/dashboard')->assertStatus(403);
        $this->actingAs($instructor)->get('/vendor/dashboard')->assertStatus(403);
    }

    public function test_registration_assigns_correct_role()
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);

        $payload = [
            'name'                  => 'New Vendor',
            'email'                 => 'newvendor@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
            'role'                  => 'vendor',
        ];

        $response = $this->post('/user/register', $payload);

        // Should redirect to login after registration
        $response->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', ['email' => 'newvendor@example.com']);

        $user = User::where('email', 'newvendor@example.com')->first();
        $this->assertNotNull($user->role);
        $this->assertEquals('vendor', $user->role->name);
    }

    public function test_registration_with_invalid_role_is_rejected()
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);

        $payload = [
            'name'                  => 'Bad Role',
            'email'                 => 'badrole@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
            'role'                  => 'not-a-real-role',
        ];

        $response = $this->post('/user/register', $payload);

        // Validation should fail for role
        $response->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'badrole@example.com']);
    }
}
