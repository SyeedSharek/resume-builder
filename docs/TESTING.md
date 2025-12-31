# Testing Documentation - AI CV Maker

## Testing Overview

The AI CV Maker application implements comprehensive testing strategies including unit tests, feature tests, integration tests, and end-to-end testing to ensure code quality and reliability.

### Testing Framework
- **PHPUnit**: 10.x for PHP testing
- **Laravel Testing**: Built-in testing utilities
- **Pest**: Modern PHP testing framework (optional)
- **Browser Testing**: Laravel Dusk for E2E tests
- **Database Testing**: In-memory SQLite for fast tests

## Test Structure

### Directory Organization
```
tests/
├── Feature/                    # Feature/Integration tests
│   ├── Auth/
│   │   ├── LoginTest.php
│   │   ├── RegistrationTest.php
│   │   └── PasswordResetTest.php
│   ├── Resume/
│   │   ├── ResumeBuilderTest.php
│   │   ├── ResumeExportTest.php
│   │   └── AIAnalysisTest.php
│   ├── Job/
│   │   ├── JobListingTest.php
│   │   ├── JobApplicationTest.php
│   │   └── InterviewTest.php
│   ├── Course/
│   │   ├── CourseEnrollmentTest.php
│   │   ├── LessonProgressTest.php
│   │   └── CertificateTest.php
│   ├── Payment/
│   │   ├── SubscriptionTest.php
│   │   ├── PaymentProcessingTest.php
│   │   └── RefundTest.php
│   └── Admin/
│       ├── UserManagementTest.php
│       ├── RevenueTest.php
│       └── SettingsTest.php
├── Unit/                       # Unit tests
│   ├── Models/
│   │   ├── UserTest.php
│   │   ├── ResumeTest.php
│   │   ├── CourseTest.php
│   │   └── JobListingTest.php
│   ├── Services/
│   │   ├── AIServiceTest.php
│   │   ├── PaymentServiceTest.php
│   │   └── ResumeBuilderServiceTest.php
│   ├── Helpers/
│   │   ├── LanguageHelperTest.php
│   │   └── SettingsHelperTest.php
│   └── Rules/
│       ├── ValidResumeTest.php
│       └── ValidJobApplicationTest.php
├── Browser/                    # Dusk E2E tests
│   ├── AuthenticationTest.php
│   ├── ResumeBuilderTest.php
│   ├── JobApplicationTest.php
│   └── CourseEnrollmentTest.php
├── Datasets/                   # Test data
│   ├── users.php
│   ├── resumes.php
│   └── courses.php
└── TestCase.php               # Base test class
```

## Test Configuration

### PHPUnit Configuration (phpunit.xml)
```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
         processIsolation="false"
         stopOnFailure="false"
         executionOrder="random"
         failOnWarning="true"
         failOnRisky="true"
         failOnEmptyTestSuite="true"
         beStrictAboutOutputDuringTests="true"
         verbose="true"
         timeoutForSmallTests="1"
         timeoutForMediumTests="10"
         timeoutForLargeTests="60">
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Feature">
            <directory>tests/Feature</directory>
        </testsuite>
        <testsuite name="Browser">
            <directory>tests/Browser</directory>
        </testsuite>
    </testsuites>
    <source>
        <include>
            <directory>app</directory>
        </include>
        <exclude>
            <directory>app/Console/Commands</directory>
            <file>app/Http/Kernel.php</file>
        </exclude>
    </source>
    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="BCRYPT_ROUNDS" value="4"/>
        <env name="CACHE_DRIVER" value="array"/>
        <env name="DB_CONNECTION" value="sqlite"/>
        <env name="DB_DATABASE" value=":memory:"/>
        <env name="MAIL_MAILER" value="array"/>
        <env name="QUEUE_CONNECTION" value="sync"/>
        <env name="SESSION_DRIVER" value="array"/>
        <env name="TELESCOPE_ENABLED" value="false"/>
    </php>
</phpunit>
```

### Test Environment (.env.testing)
```env
APP_NAME="AI CV Maker Test"
APP_ENV=testing
APP_KEY=base64:test-key-for-testing-only
APP_DEBUG=true
APP_URL=http://localhost

# Test Database
DB_CONNECTION=sqlite
DB_DATABASE=:memory:

# Test Cache & Session
CACHE_DRIVER=array
SESSION_DRIVER=array
QUEUE_CONNECTION=sync

# Test Mail
MAIL_MAILER=array

# Test Payment (Use test keys)
STRIPE_KEY=pk_test_test_key
STRIPE_SECRET=sk_test_test_secret

# Test AI (Mock responses)
OPENAI_API_KEY=test_key
AI_MOCK_RESPONSES=true

# Disable external services
TELESCOPE_ENABLED=false
DEBUGBAR_ENABLED=false
```

## Base Test Classes

### Main Test Case (TestCase.php)
```php
<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, RefreshDatabase, WithFaker;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed essential data for tests
        $this->seed([
            \Database\Seeders\RoleSeeder::class,
            \Database\Seeders\SettingSeeder::class,
        ]);
        
        // Mock external services
        $this->mockExternalServices();
    }
    
    protected function mockExternalServices(): void
    {
        // Mock AI services
        $this->mock(\App\Services\AIService::class, function ($mock) {
            $mock->shouldReceive('analyzeResume')
                 ->andReturn([
                     'score' => 85,
                     'suggestions' => ['Add more keywords', 'Improve formatting']
                 ]);
        });
        
        // Mock payment services
        $this->mock(\App\Services\PaymentService::class, function ($mock) {
            $mock->shouldReceive('createPaymentIntent')
                 ->andReturn(['id' => 'pi_test_123', 'status' => 'succeeded']);
        });
    }
    
    protected function createUser($role = 'customer', $attributes = [])
    {
        $user = \App\Models\User::factory()->create($attributes);
        $roleModel = \App\Models\Role::where('name', $role)->first();
        $user->update(['role_id' => $roleModel->id]);
        
        return $user;
    }
    
    protected function actingAsAdmin()
    {
        return $this->actingAs($this->createUser('admin'));
    }
    
    protected function actingAsCustomer()
    {
        return $this->actingAs($this->createUser('customer'));
    }
    
    protected function actingAsInstructor()
    {
        return $this->actingAs($this->createUser('instructor'));
    }
    
    protected function actingAsVendor()
    {
        return $this->actingAs($this->createUser('vendor'));
    }
}
```

### Feature Test Base
```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

abstract class FeatureTestCase extends TestCase
{
    use RefreshDatabase;
    
    protected function assertJsonValidationErrors($response, $fields)
    {
        $response->assertStatus(422);
        
        foreach ($fields as $field) {
            $response->assertJsonValidationErrors($field);
        }
    }
    
    protected function assertRedirectsWithSuccess($response, $route, $message = null)
    {
        $response->assertRedirect(route($route));
        
        if ($message) {
            $response->assertSessionHas('success', $message);
        }
    }
    
    protected function assertDatabaseHasModel($model, $attributes = [])
    {
        $this->assertDatabaseHas($model->getTable(), array_merge([
            'id' => $model->id
        ], $attributes));
    }
}
```

## Unit Tests

### Model Tests
```php
<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\User;
use App\Models\Resume;
use App\Models\Role;

class UserTest extends TestCase
{
    /** @test */
    public function it_belongs_to_a_role()
    {
        $role = Role::factory()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        
        $this->assertInstanceOf(Role::class, $user->role);
        $this->assertEquals($role->id, $user->role->id);
    }
    
    /** @test */
    public function it_has_many_resumes()
    {
        $user = User::factory()->create();
        $resumes = Resume::factory()->count(3)->create(['user_id' => $user->id]);
        
        $this->assertCount(3, $user->resumes);
        $this->assertInstanceOf(Resume::class, $user->resumes->first());
    }
    
    /** @test */
    public function it_can_check_if_user_has_role()
    {
        $adminRole = Role::factory()->create(['name' => 'admin']);
        $user = User::factory()->create(['role_id' => $adminRole->id]);
        
        $this->assertTrue($user->hasRole('admin'));
        $this->assertFalse($user->hasRole('customer'));
    }
    
    /** @test */
    public function it_can_get_full_name_attribute()
    {
        $user = User::factory()->create([
            'name' => 'John Doe'
        ]);
        
        $this->assertEquals('John Doe', $user->full_name);
    }
    
    /** @test */
    public function it_hashes_password_when_creating_user()
    {
        $user = User::factory()->create(['password' => 'password123']);
        
        $this->assertTrue(\Hash::check('password123', $user->password));
    }
}
```

### Service Tests
```php
<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\ResumeBuilderService;
use App\Models\User;
use App\Models\Resume;
use App\Models\Experience;

class ResumeBuilderServiceTest extends TestCase
{
    private ResumeBuilderService $service;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ResumeBuilderService::class);
    }
    
    /** @test */
    public function it_can_create_resume_for_user()
    {
        $user = User::factory()->create();
        $data = [
            'title' => 'Software Developer Resume',
            'template_id' => 1
        ];
        
        $resume = $this->service->createResume($user, $data);
        
        $this->assertInstanceOf(Resume::class, $resume);
        $this->assertEquals($user->id, $resume->user_id);
        $this->assertEquals('Software Developer Resume', $resume->title);
    }
    
    /** @test */
    public function it_can_add_experience_to_resume()
    {
        $resume = Resume::factory()->create();
        $experienceData = [
            'job_title' => 'Senior Developer',
            'company_name' => 'Tech Corp',
            'start_date' => '2020-01-01',
            'end_date' => '2023-01-01',
            'description' => 'Developed web applications'
        ];
        
        $experience = $this->service->addExperience($resume, $experienceData);
        
        $this->assertInstanceOf(Experience::class, $experience);
        $this->assertEquals($resume->id, $experience->resume_id);
        $this->assertEquals('Senior Developer', $experience->job_title);
    }
    
    /** @test */
    public function it_can_calculate_resume_completeness()
    {
        $resume = Resume::factory()->create();
        
        // Add some sections
        Experience::factory()->create(['resume_id' => $resume->id]);
        
        $completeness = $this->service->calculateCompleteness($resume);
        
        $this->assertIsFloat($completeness);
        $this->assertGreaterThan(0, $completeness);
        $this->assertLessThanOrEqual(100, $completeness);
    }
    
    /** @test */
    public function it_throws_exception_for_invalid_template()
    {
        $user = User::factory()->create();
        
        $this->expectException(\InvalidArgumentException::class);
        
        $this->service->createResume($user, [
            'title' => 'Test Resume',
            'template_id' => 999 // Non-existent template
        ]);
    }
}
```

## Feature Tests

### Authentication Tests
```php
<?php

namespace Tests\Feature\Auth;

use Tests\Feature\FeatureTestCase;
use App\Models\User;
use App\Models\Role;

class LoginTest extends FeatureTestCase
{
    /** @test */
    public function user_can_view_login_form()
    {
        $response = $this->get(route('login'));
        
        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }
    
    /** @test */
    public function user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123')
        ]);
        
        $response = $this->post(route('user_login'), [
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);
        
        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
    
    /** @test */
    public function user_cannot_login_with_invalid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123')
        ]);
        
        $response = $this->post(route('user_login'), [
            'email' => 'test@example.com',
            'password' => 'wrongpassword'
        ]);
        
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }
    
    /** @test */
    public function admin_is_redirected_to_admin_dashboard()
    {
        $admin = $this->createUser('admin');
        
        $response = $this->post(route('user_login'), [
            'email' => $admin->email,
            'password' => 'password'
        ]);
        
        $response->assertRedirect(route('admin.dashboard'));
    }
    
    /** @test */
    public function login_form_validates_required_fields()
    {
        $response = $this->post(route('user_login'), []);
        
        $this->assertJsonValidationErrors($response, ['email', 'password']);
    }
}
```

### Resume Builder Tests
```php
<?php

namespace Tests\Feature\Resume;

use Tests\Feature\FeatureTestCase;
use App\Models\User;
use App\Models\Resume;
use App\Models\Experience;

class ResumeBuilderTest extends FeatureTestCase
{
    /** @test */
    public function customer_can_create_resume()
    {
        $user = $this->createUser('customer');
        
        $response = $this->actingAs($user)->post(route('resumes.store'), [
            'title' => 'My Professional Resume',
            'template_id' => 1
        ]);
        
        $response->assertStatus(201);
        $this->assertDatabaseHas('resumes', [
            'user_id' => $user->id,
            'title' => 'My Professional Resume'
        ]);
    }
    
    /** @test */
    public function customer_can_add_experience_to_resume()
    {
        $user = $this->createUser('customer');
        $resume = Resume::factory()->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user)->post(route('experiences.store'), [
            'resume_id' => $resume->id,
            'job_title' => 'Software Engineer',
            'company_name' => 'Tech Company',
            'start_date' => '2020-01-01',
            'end_date' => '2023-01-01',
            'description' => 'Developed web applications using Laravel'
        ]);
        
        $response->assertStatus(201);
        $this->assertDatabaseHas('experiences', [
            'resume_id' => $resume->id,
            'job_title' => 'Software Engineer'
        ]);
    }
    
    /** @test */
    public function customer_can_update_experience()
    {
        $user = $this->createUser('customer');
        $experience = Experience::factory()->create([
            'user_id' => $user->id,
            'job_title' => 'Junior Developer'
        ]);
        
        $response = $this->actingAs($user)->put(route('experiences.update', $experience), [
            'job_title' => 'Senior Developer',
            'company_name' => $experience->company_name,
            'start_date' => $experience->start_date,
            'description' => $experience->description
        ]);
        
        $response->assertStatus(200);
        $this->assertDatabaseHas('experiences', [
            'id' => $experience->id,
            'job_title' => 'Senior Developer'
        ]);
    }
    
    /** @test */
    public function customer_cannot_access_other_users_resume()
    {
        $user1 = $this->createUser('customer');
        $user2 = $this->createUser('customer');
        $resume = Resume::factory()->create(['user_id' => $user2->id]);
        
        $response = $this->actingAs($user1)->get(route('resumes.show', $resume));
        
        $response->assertStatus(403);
    }
    
    /** @test */
    public function resume_creation_validates_required_fields()
    {
        $user = $this->createUser('customer');
        
        $response = $this->actingAs($user)->post(route('resumes.store'), []);
        
        $this->assertJsonValidationErrors($response, ['title']);
    }
}
```

### Job Application Tests
```php
<?php

namespace Tests\Feature\Job;

use Tests\Feature\FeatureTestCase;
use App\Models\User;
use App\Models\JobListing;
use App\Models\JobApplication;
use App\Models\Resume;

class JobApplicationTest extends FeatureTestCase
{
    /** @test */
    public function customer_can_apply_for_job()
    {
        $customer = $this->createUser('customer');
        $vendor = $this->createUser('vendor');
        $resume = Resume::factory()->create(['user_id' => $customer->id]);
        $job = JobListing::factory()->create(['company_id' => $vendor->company->id]);
        
        $response = $this->actingAs($customer)->post(route('jobs.apply', $job), [
            'resume_id' => $resume->id,
            'cover_letter' => 'I am interested in this position...'
        ]);
        
        $response->assertStatus(201);
        $this->assertDatabaseHas('job_applications', [
            'user_id' => $customer->id,
            'job_listing_id' => $job->id,
            'resume_id' => $resume->id
        ]);
    }
    
    /** @test */
    public function customer_cannot_apply_twice_for_same_job()
    {
        $customer = $this->createUser('customer');
        $job = JobListing::factory()->create();
        $resume = Resume::factory()->create(['user_id' => $customer->id]);
        
        // First application
        JobApplication::factory()->create([
            'user_id' => $customer->id,
            'job_listing_id' => $job->id
        ]);
        
        // Second application attempt
        $response = $this->actingAs($customer)->post(route('jobs.apply', $job), [
            'resume_id' => $resume->id,
            'cover_letter' => 'Second application'
        ]);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['job_listing_id']);
    }
    
    /** @test */
    public function vendor_can_view_job_applications()
    {
        $vendor = $this->createUser('vendor');
        $job = JobListing::factory()->create(['company_id' => $vendor->company->id]);
        $applications = JobApplication::factory()->count(3)->create([
            'job_listing_id' => $job->id
        ]);
        
        $response = $this->actingAs($vendor)->get(route('vendor.applications.index'));
        
        $response->assertStatus(200);
        $response->assertViewHas('applications');
    }
}
```

## Browser Tests (Laravel Dusk)

### Dusk Test Setup
```php
<?php

namespace Tests\Browser;

use Laravel\Dusk\TestCase as BaseTestCase;
use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;

abstract class DuskTestCase extends BaseTestCase
{
    use CreatesApplication;
    
    public static function prepare()
    {
        if (! static::runningInSail()) {
            static::startChromeDriver();
        }
    }
    
    protected function driver()
    {
        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
            '--disable-gpu',
            '--headless',
            '--no-sandbox',
            '--disable-dev-shm-usage',
        ])->unless($this->hasHeadlessDisabled(), function ($items) {
            return $items->forget(3);
        })->all());
        
        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? 'http://localhost:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }
}
```

### End-to-End Tests
```php
<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use App\Models\User;

class ResumeBuilderTest extends DuskTestCase
{
    /** @test */
    public function user_can_complete_resume_building_process()
    {
        $user = $this->createUser('customer');
        
        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                    ->visit('/customer/dashboard')
                    ->assertSee('Resume Builder')
                    ->click('@create-resume-btn')
                    ->waitForRoute('resumes.create')
                    ->type('title', 'My Professional Resume')
                    ->select('template_id', '1')
                    ->click('@save-resume-btn')
                    ->waitForRoute('experiences.index')
                    ->assertSee('Add Experience')
                    ->click('@add-experience-btn')
                    ->type('job_title', 'Software Engineer')
                    ->type('company_name', 'Tech Corp')
                    ->type('start_date', '2020-01-01')
                    ->type('end_date', '2023-01-01')
                    ->type('description', 'Developed web applications')
                    ->click('@save-experience-btn')
                    ->waitForText('Experience added successfully')
                    ->assertSee('Software Engineer');
        });
    }
    
    /** @test */
    public function user_can_preview_and_download_resume()
    {
        $user = $this->createUser('customer');
        $resume = Resume::factory()->create(['user_id' => $user->id]);
        
        $this->browse(function (Browser $browser) use ($user, $resume) {
            $browser->loginAs($user)
                    ->visit("/resumes/{$resume->id}/preview")
                    ->assertSee($resume->title)
                    ->click('@download-pdf-btn')
                    ->waitFor('@download-success-message')
                    ->assertSee('Resume downloaded successfully');
        });
    }
}
```

## Test Data & Factories

### Model Factories
```php
<?php

namespace Database\Factories;

use App\Models\Resume;
use App\Models\User;
use App\Models\ResumeTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResumeFactory extends Factory
{
    protected $model = Resume::class;
    
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->jobTitle() . ' Resume',
            'template_id' => ResumeTemplate::factory(),
            'status' => 'draft',
            'content' => [
                'personal_info' => [
                    'name' => $this->faker->name(),
                    'email' => $this->faker->email(),
                    'phone' => $this->faker->phoneNumber(),
                    'address' => $this->faker->address(),
                ]
            ],
            'is_public' => false,
            'download_count' => 0,
        ];
    }
    
    public function published()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'published',
                'is_public' => true,
            ];
        });
    }
    
    public function withExperiences($count = 3)
    {
        return $this->afterCreating(function (Resume $resume) use ($count) {
            \App\Models\Experience::factory()
                ->count($count)
                ->create(['resume_id' => $resume->id, 'user_id' => $resume->user_id]);
        });
    }
}
```

### Test Datasets
```php
<?php

// tests/Datasets/users.php
dataset('user_roles', [
    'admin' => ['admin'],
    'customer' => ['customer'],
    'instructor' => ['instructor'],
    'vendor' => ['vendor'],
]);

dataset('invalid_emails', [
    'invalid-email',
    'test@',
    '@example.com',
    'test.example.com',
]);

dataset('password_variations', [
    'short' => '123',
    'no_uppercase' => 'password123',
    'no_lowercase' => 'PASSWORD123',
    'no_numbers' => 'Password',
    'valid' => 'Password123',
]);
```

## Test Utilities & Helpers

### Custom Assertions
```php
<?php

namespace Tests\Concerns;

trait CustomAssertions
{
    protected function assertEmailSent($mailable, $recipient = null)
    {
        \Mail::assertSent($mailable, function ($mail) use ($recipient) {
            if ($recipient) {
                return $mail->hasTo($recipient);
            }
            return true;
        });
    }
    
    protected function assertJobDispatched($job, $queue = null)
    {
        \Queue::assertPushed($job, function ($job) use ($queue) {
            if ($queue) {
                return $job->queue === $queue;
            }
            return true;
        });
    }
    
    protected function assertNotificationSent($notifiable, $notification)
    {
        \Notification::assertSentTo($notifiable, $notification);
    }
    
    protected function assertDatabaseHasCount($table, $count, $conditions = [])
    {
        $actualCount = \DB::table($table)->where($conditions)->count();
        $this->assertEquals($count, $actualCount, 
            "Expected {$count} records in {$table}, found {$actualCount}");
    }
}
```

### Test Traits
```php
<?php

namespace Tests\Concerns;

use App\Models\User;
use App\Models\Resume;
use App\Models\Course;

trait CreatesTestData
{
    protected function createUserWithResume($role = 'customer')
    {
        $user = $this->createUser($role);
        $resume = Resume::factory()->create(['user_id' => $user->id]);
        
        return [$user, $resume];
    }
    
    protected function createCourseWithInstructor()
    {
        $instructor = $this->createUser('instructor');
        $course = Course::factory()->create(['instructor_id' => $instructor->id]);
        
        return [$instructor, $course];
    }
    
    protected function createJobWithApplications($applicationCount = 3)
    {
        $vendor = $this->createUser('vendor');
        $job = JobListing::factory()->create(['company_id' => $vendor->company->id]);
        
        $applications = collect();
        for ($i = 0; $i < $applicationCount; $i++) {
            $customer = $this->createUser('customer');
            $resume = Resume::factory()->create(['user_id' => $customer->id]);
            $application = JobApplication::factory()->create([
                'user_id' => $customer->id,
                'job_listing_id' => $job->id,
                'resume_id' => $resume->id
            ]);
            $applications->push($application);
        }
        
        return [$vendor, $job, $applications];
    }
}
```

## Running Tests

### Test Commands
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run tests with coverage
php artisan test --coverage

# Run tests in parallel
php artisan test --parallel

# Run specific test file
php artisan test tests/Feature/Auth/LoginTest.php

# Run specific test method
php artisan test --filter=test_user_can_login

# Run tests with verbose output
php artisan test --verbose

# Run browser tests
php artisan dusk

# Run browser tests in specific browser
php artisan dusk --browse
```

### Continuous Integration
```yaml
# .github/workflows/tests.yml
name: Tests

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest
    
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: password
          MYSQL_DATABASE: ai_cv_maker_test
        ports:
          - 3306:3306
        options: --health-cmd="mysqladmin ping" --health-interval=10s --health-timeout=5s --health-retries=3
      
      redis:
        image: redis:alpine
        ports:
          - 6379:6379
        options: --health-cmd="redis-cli ping" --health-interval=10s --health-timeout=5s --health-retries=3
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.1'
        extensions: mbstring, dom, fileinfo, mysql, redis
        coverage: xdebug
    
    - name: Install dependencies
      run: |
        composer install --no-progress --prefer-dist --optimize-autoloader
        npm install
    
    - name: Prepare Laravel Application
      run: |
        cp .env.testing .env
        php artisan key:generate
        php artisan migrate --force
    
    - name: Run tests
      run: php artisan test --coverage --min=80
    
    - name: Upload coverage reports
      uses: codecov/codecov-action@v3
```

## Performance Testing

### Load Testing with Artillery
```yaml
# artillery-config.yml
config:
  target: 'http://localhost:8000'
  phases:
    - duration: 60
      arrivalRate: 10
      name: "Warm up"
    - duration: 120
      arrivalRate: 50
      name: "Load test"
    - duration: 60
      arrivalRate: 100
      name: "Stress test"

scenarios:
  - name: "Resume creation flow"
    weight: 70
    flow:
      - post:
          url: "/login"
          json:
            email: "test@example.com"
            password: "password"
      - post:
          url: "/customer/resumes"
          json:
            title: "Test Resume"
            template_id: 1
      - get:
          url: "/customer/resumes/{{ id }}"
  
  - name: "Job search flow"
    weight: 30
    flow:
      - get:
          url: "/jobs"
      - get:
          url: "/jobs/{{ $randomInt(1, 100) }}"
```

For additional testing information, see the [Deployment Guide](DEPLOYMENT.md) and [FAQ](FAQ.md).