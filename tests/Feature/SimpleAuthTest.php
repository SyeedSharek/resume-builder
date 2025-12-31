<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class SimpleAuthTest extends TestCase
{
    use RefreshDatabase, WithoutMiddleware;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'customer']);
        Role::create(['name' => 'instructor']);
        Role::create(['name' => 'vendor']);
    }

    /** @test */
    public function test_register_admin_user()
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
                    'user' => ['id', 'name', 'email'],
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
    public function test_register_customer_user()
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
    public function test_register_instructor_user()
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
    public function test_register_vendor_user()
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
    public function test_registration_validation()
    {
        $response = $this->postJson('/api/register', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password', 'role']);
    }

    /** @test */
    public function test_unique_email_validation()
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
    public function test_login_success()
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
    public function test_login_failure()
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
    public function test_logout_success()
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
    }

    /** @test */
    public function test_complete_auth_flow()
    {
        // 1. Register
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'role' => 'customer'
        ]);
        
        $registerResponse->assertStatus(201);
        $token = $registerResponse->json('data.token');

        // 2. Access protected route
        $profileResponse = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/profile');
        $profileResponse->assertStatus(200);

        // 3. Logout
        $logoutResponse = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->postJson('/api/logout');
        $logoutResponse->assertStatus(200);

        // 4. Verify access denied after logout
        $deniedResponse = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/profile');
        $deniedResponse->assertStatus(401);
    }
}