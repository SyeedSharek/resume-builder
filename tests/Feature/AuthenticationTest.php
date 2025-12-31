<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);
    }

    /** @test */
    public function can_register_admin_user()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin'
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email', 'roles'],
                    'token',
                    'token_type'
                ]
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@test.com',
            'name' => 'Admin User'
        ]);
    }

    /** @test */
    public function can_register_customer_user()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'password' => 'password123',
            'role' => 'customer'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('users', ['email' => 'customer@test.com']);
    }

    /** @test */
    public function can_register_instructor_user()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Instructor User',
            'email' => 'instructor@test.com',
            'password' => 'password123',
            'role' => 'instructor'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('users', ['email' => 'instructor@test.com']);
    }

    /** @test */
    public function can_register_vendor_user()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Vendor User',
            'email' => 'vendor@test.com',
            'password' => 'password123',
            'role' => 'vendor'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('users', ['email' => 'vendor@test.com']);
    }

    /** @test */
    public function registration_requires_all_fields()
    {
        $response = $this->postJson('/api/register', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password', 'role']);
    }

    /** @test */
    public function registration_requires_unique_email()
    {
        User::factory()->create(['email' => 'test@test.com']);

        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => 'password123',
            'role' => 'customer'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@test.com',
            'password' => bcrypt('password123')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@test.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email'],
                    'token',
                    'token_type'
                ]
            ]);
    }

    /** @test */
    public function cannot_login_with_invalid_credentials()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'invalid@test.com',
            'password' => 'wrongpassword'
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid credentials'
            ]);
    }

    /** @test */
    public function can_logout_and_revoke_token()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/logout');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Logged out successfully'
            ]);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'tokenable_type' => User::class
        ]);
    }

    /** @test */
    public function protected_routes_fail_after_logout()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        // Logout
        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->postJson('/api/logout')
            ->assertStatus(200);

        // Try to access protected route with same token
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/profile');

        $response->assertStatus(401);
    }

    /** @test */
    public function admin_flow_register_login_access_logout()
    {
        // Register
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin'
        ]);
        $registerResponse->assertStatus(201);
        $token = $registerResponse->json('data.token');

        // Access protected admin route
        $dashboardResponse = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/admin/dashboard');
        $dashboardResponse->assertStatus(200);

        // Logout
        $logoutResponse = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->postJson('/api/logout');
        $logoutResponse->assertStatus(200);

        // Verify access denied after logout
        $deniedResponse = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/admin/dashboard');
        $deniedResponse->assertStatus(401);
    }

    /** @test */
    public function customer_flow_register_login_access_logout()
    {
        // Register
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'password' => 'password123',
            'role' => 'customer'
        ]);
        $registerResponse->assertStatus(201);
        $token = $registerResponse->json('data.token');

        // Access protected customer route
        $dashboardResponse = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/customer/dashboard');
        $dashboardResponse->assertStatus(200);

        // Logout
        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->postJson('/api/logout')
            ->assertStatus(200);

        // Verify access denied
        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/customer/dashboard')
            ->assertStatus(401);
    }

    /** @test */
    public function instructor_flow_register_login_access_logout()
    {
        // Register
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Instructor User',
            'email' => 'instructor@test.com',
            'password' => 'password123',
            'role' => 'instructor'
        ]);
        $registerResponse->assertStatus(201);
        $token = $registerResponse->json('data.token');

        // Access protected instructor route
        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/instructor/dashboard')
            ->assertStatus(200);

        // Logout and verify access denied
        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->postJson('/api/logout')
            ->assertStatus(200);

        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/instructor/dashboard')
            ->assertStatus(401);
    }

    /** @test */
    public function vendor_flow_register_login_access_logout()
    {
        // Register
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Vendor User',
            'email' => 'vendor@test.com',
            'password' => 'password123',
            'role' => 'vendor'
        ]);
        $registerResponse->assertStatus(201);
        $token = $registerResponse->json('data.token');

        // Access protected vendor route
        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/vendor/dashboard')
            ->assertStatus(200);

        // Logout and verify access denied
        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->postJson('/api/logout')
            ->assertStatus(200);

        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/vendor/dashboard')
            ->assertStatus(401);
    }

    /** @test */
    public function role_based_access_control_works()
    {
        // Create customer user
        $customerResponse = $this->postJson('/api/register', [
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'password' => 'password123',
            'role' => 'customer'
        ]);
        $customerToken = $customerResponse->json('data.token');

        // Customer cannot access admin routes
        $this->withHeaders(['Authorization' => 'Bearer ' . $customerToken])
            ->getJson('/api/admin/dashboard')
            ->assertStatus(403);

        // Customer cannot access vendor routes
        $this->withHeaders(['Authorization' => 'Bearer ' . $customerToken])
            ->getJson('/api/vendor/dashboard')
            ->assertStatus(403);
    }
}