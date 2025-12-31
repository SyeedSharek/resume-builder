<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use App\Models\Resume;
use App\Models\Job;
use App\Models\Course;
use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;

class ApiTestSuite extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $adminUser;
    protected $customerUser;
    protected $instructorUser;
    protected $vendorUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestUsers();
    }

    private function setupTestUsers()
    {
        $this->adminUser = User::factory()->create(['email' => 'admin@test.com']);
        $this->adminUser->assignRole('admin');

        $this->customerUser = User::factory()->create(['email' => 'customer@test.com']);
        $this->customerUser->assignRole('customer');

        $this->instructorUser = User::factory()->create(['email' => 'instructor@test.com']);
        $this->instructorUser->assignRole('instructor');

        $this->vendorUser = User::factory()->create(['email' => 'vendor@test.com']);
        $this->vendorUser->assignRole('vendor');
    }

    /** @test */
    public function admin_authentication_flow()
    {
        $response = $this->postJson('/api/v1/admin/login', [
            'email' => 'admin@test.com',
            'password' => 'password'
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

        $token = $response->json('data.token');

        $response = $this->withHeaders(['Authorization' => "Bearer $token"])
                        ->getJson('/api/v1/admin/profile');
        $response->assertStatus(200)->assertJson(['success' => true]);

        $response = $this->withHeaders(['Authorization' => "Bearer $token"])
                        ->postJson('/api/v1/admin/logout');
        $response->assertStatus(200)->assertJson(['success' => true]);
    }

    /** @test */
    public function admin_user_management_flow()
    {
        Sanctum::actingAs($this->adminUser);

        $response = $this->getJson('/api/v1/admin/dashboard');
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'total_users',
                        'total_revenue',
                        'active_subscriptions'
                    ]
                ]);

        $response = $this->getJson('/api/v1/admin/users?page=1&per_page=10');
        $response->assertStatus(200)
                ->assertJsonStructure(['data', 'meta']);

        $userData = [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'password' => 'password123',
            'role' => 'customer'
        ];

        $response = $this->postJson('/api/v1/admin/users', $userData);
        $response->assertStatus(201)->assertJson(['success' => true]);

        $userId = $response->json('data.id');

        $response = $this->putJson("/api/v1/admin/users/$userId", [
            'name' => 'Updated User Name'
        ]);
        $response->assertStatus(200);

        $response = $this->deleteJson("/api/v1/admin/users/$userId");
        $response->assertStatus(200);
    }

    /** @test */
    public function customer_authentication_and_authorization()
    {
        $response = $this->postJson('/api/v1/customer/login', [
            'email' => 'customer@test.com',
            'password' => 'password'
        ]);

        $response->assertStatus(200);
        $token = $response->json('data.token');

        $response = $this->withHeaders(['Authorization' => "Bearer $token"])
                        ->getJson('/api/v1/admin/dashboard');
        $response->assertStatus(403)->assertJson(['success' => false]);

        $response = $this->withHeaders(['Authorization' => "Bearer $token"])
                        ->getJson('/api/v1/customer/dashboard');
        $response->assertStatus(200)->assertJson(['success' => true]);
    }

    /** @test */
    public function customer_resume_management_flow()
    {
        Sanctum::actingAs($this->customerUser);

        $response = $this->getJson('/api/v1/customer/resumes');
        $response->assertStatus(200)->assertJsonStructure(['data', 'meta']);

        $resumeData = [
            'title' => 'Software Developer Resume',
            'template_id' => 1,
            'personal_info' => [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '+1234567890'
            ],
            'summary' => 'Experienced software developer...'
        ];

        $response = $this->postJson('/api/v1/customer/resumes', $resumeData);
        $response->assertStatus(201)->assertJson(['success' => true]);

        $resumeId = $response->json('data.id');

        $response = $this->putJson("/api/v1/customer/resumes/$resumeId", [
            'title' => 'Updated Resume Title'
        ]);
        $response->assertStatus(200);

        $response = $this->postJson("/api/v1/customer/resumes/$resumeId/duplicate");
        $response->assertStatus(201);

        $response = $this->deleteJson("/api/v1/customer/resumes/$resumeId");
        $response->assertStatus(200);
    }

    /** @test */
    public function instructor_course_management_flow()
    {
        Sanctum::actingAs($this->instructorUser);

        $response = $this->getJson('/api/v1/instructor/dashboard');
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'total_courses',
                        'total_students',
                        'total_earnings'
                    ]
                ]);

        $courseData = [
            'title' => 'Advanced PHP Development',
            'description' => 'Learn advanced PHP concepts...',
            'short_description' => 'Master PHP development',
            'category_id' => 1,
            'level' => 'intermediate',
            'price' => 99.99,
            'duration_hours' => 40
        ];

        $response = $this->postJson('/api/v1/instructor/courses', $courseData);
        $response->assertStatus(201)->assertJson(['success' => true]);

        $courseId = $response->json('data.id');

        $response = $this->postJson("/api/v1/instructor/courses/$courseId/publish");
        $response->assertStatus(200);

        $response = $this->getJson('/api/v1/instructor/earnings');
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'total_earnings',
                        'pending_earnings',
                        'paid_earnings'
                    ]
                ]);
    }

    /** @test */
    public function vendor_job_posting_flow()
    {
        Sanctum::actingAs($this->vendorUser);

        $response = $this->getJson('/api/v1/vendor/dashboard');
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'active_jobs',
                        'total_applications',
                        'shortlisted_candidates'
                    ]
                ]);

        $jobData = [
            'title' => 'Senior Software Developer',
            'description' => 'We are looking for an experienced developer...',
            'requirements' => '5+ years experience in PHP...',
            'job_type' => 'full-time',
            'experience_level' => 'senior',
            'location' => 'New York, NY',
            'remote' => true,
            'salary_min' => 80000,
            'salary_max' => 120000,
            'salary_currency' => 'USD',
            'expires_at' => now()->addDays(30)->toDateString()
        ];

        $response = $this->postJson('/api/v1/vendor/jobs', $jobData);
        $response->assertStatus(201)->assertJson(['success' => true]);

        $jobId = $response->json('data.id');

        $response = $this->postJson("/api/v1/vendor/jobs/$jobId/publish");
        $response->assertStatus(200);
    }

    /** @test */
    public function authentication_failure_scenarios()
    {
        $response = $this->postJson('/api/v1/admin/login', [
            'email' => 'admin@test.com',
            'password' => 'wrongpassword'
        ]);
        $response->assertStatus(401)->assertJson(['success' => false]);

        $response = $this->getJson('/api/v1/admin/dashboard');
        $response->assertStatus(401);

        $response = $this->withHeaders(['Authorization' => 'Bearer invalid-token'])
                        ->getJson('/api/v1/admin/dashboard');
        $response->assertStatus(401);
    }

    /** @test */
    public function authorization_failure_scenarios()
    {
        Sanctum::actingAs($this->customerUser);
        $response = $this->getJson('/api/v1/admin/users');
        $response->assertStatus(403);

        Sanctum::actingAs($this->instructorUser);
        $response = $this->getJson('/api/v1/vendor/jobs');
        $response->assertStatus(403);

        Sanctum::actingAs($this->vendorUser);
        $response = $this->getJson('/api/v1/instructor/courses');
        $response->assertStatus(403);
    }

    /** @test */
    public function validation_error_scenarios()
    {
        Sanctum::actingAs($this->customerUser);

        $response = $this->postJson('/api/v1/customer/resumes', [
            'title' => ''
        ]);
        $response->assertStatus(422)
                ->assertJsonStructure(['success', 'message', 'errors']);

        Sanctum::actingAs($this->adminUser);
        $response = $this->postJson('/api/v1/admin/users', [
            'name' => 'Test User',
            'email' => 'invalid-email',
            'password' => 'password'
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function api_response_format_consistency()
    {
        Sanctum::actingAs($this->adminUser);

        $response = $this->getJson('/api/v1/admin/dashboard');
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data',
                    'errors',
                    'meta' => [
                        'timestamp',
                        'request_id',
                        'version'
                    ]
                ]);
    }
}