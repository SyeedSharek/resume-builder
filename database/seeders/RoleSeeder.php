<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define comprehensive permissions based on routes and sidebar navigation
        $permissions = [
            // Admin Dashboard & Analytics
            'admin.dashboard', 'admin.analytics', 'admin.search',

            // User Management
            'admin.users.view', 'admin.users.create', 'admin.users.edit', 'admin.users.delete',
            'admin.roles.view', 'admin.roles.create', 'admin.roles.edit', 'admin.roles.delete',

            // Subscription Management
            'admin.plans.view', 'admin.plans.create', 'admin.plans.edit', 'admin.plans.delete',
            'admin.subscriptions.view', 'admin.subscriptions.create', 'admin.subscriptions.edit', 'admin.subscriptions.delete',
            'admin.pricing.view', 'admin.pricing.create', 'admin.pricing.edit', 'admin.pricing.delete',

            // AI Tools & Configuration
            'admin.ai-tools.view', 'admin.ai-tools.create', 'admin.ai-tools.edit', 'admin.ai-tools.delete',
            'admin.api-keys.view', 'admin.api-keys.create', 'admin.api-keys.edit', 'admin.api-keys.delete',
            'admin.ai-quotas.view', 'admin.ai-quotas.create', 'admin.ai-quotas.edit', 'admin.ai-quotas.delete',

            // Financial Management
            'admin.revenue.view', 'admin.revenue.create', 'admin.revenue.edit', 'admin.revenue.delete',
            'admin.payouts.view', 'admin.payouts.create', 'admin.payouts.edit', 'admin.payouts.delete',
            'admin.invoices.view', 'admin.invoices.create', 'admin.invoices.edit', 'admin.invoices.delete',
            'admin.refunds.view', 'admin.refunds.create', 'admin.refunds.edit', 'admin.refunds.delete',

            // Resume Management
            'admin.resume-templates.view', 'admin.resume-templates.create', 'admin.resume-templates.edit', 'admin.resume-templates.delete',

            // Website Content Management
            'admin.landing-page-content.view', 'admin.landing-page-content.edit',
            'admin.about-content.view', 'admin.about-content.edit',
            'admin.templates-page-content.view', 'admin.templates-page-content.edit',
            'admin.testimonials.view', 'admin.testimonials.create', 'admin.testimonials.edit', 'admin.testimonials.delete',

            // Settings
            'admin.settings.general', 'admin.settings.branding', 'admin.settings.contact',
            'admin.settings.seo', 'admin.settings.email', 'admin.settings.payments',
            'admin.settings.users', 'admin.settings.security', 'admin.settings.localization',
            'admin.settings.performance',

            // System Health
            'admin.system-health.view', 'admin.activity-logs.view', 'admin.support.view',

            // Customer Permissions
            'customer.dashboard', 'customer.profile.view', 'customer.profile.edit',

            // Resume & Documents
            'customer.resumes.view', 'customer.resumes.create', 'customer.resumes.edit', 'customer.resumes.delete',
            'customer.cover-letters.view', 'customer.cover-letters.create', 'customer.cover-letters.edit', 'customer.cover-letters.delete',
            'customer.resignation-letters.view', 'customer.resignation-letters.create', 'customer.resignation-letters.edit', 'customer.resignation-letters.delete',

            // Profile Sections
            'customer.experiences.view', 'customer.experiences.create', 'customer.experiences.edit', 'customer.experiences.delete',
            'customer.educations.view', 'customer.educations.create', 'customer.educations.edit', 'customer.educations.delete',
            'customer.skills.view', 'customer.skills.create', 'customer.skills.edit', 'customer.skills.delete',
            'customer.projects.view', 'customer.projects.create', 'customer.projects.edit', 'customer.projects.delete',
            'customer.certifications.view', 'customer.certifications.create', 'customer.certifications.edit', 'customer.certifications.delete',
            'customer.summaries.view', 'customer.summaries.create', 'customer.summaries.edit', 'customer.summaries.delete',

            // Job Search
            'customer.jobs.view', 'customer.jobs.apply', 'customer.jobs.save',

            // Learning Management
            'customer.learning.dashboard', 'customer.learning.courses', 'customer.learning.enroll',
            'customer.learning.study', 'customer.learning.assignments', 'customer.learning.certificates',

            // Subscriptions & Payments
            'customer.subscriptions.view', 'customer.checkout.process', 'customer.payments.view',

            // AI Assistant
            'customer.ai.generate-summary', 'customer.ai.optimize-experience', 'customer.ai.scan-ats',
            'customer.ai.recommend-skills', 'customer.ai.generate-cover-letter', 'customer.ai.analyze-resume',

            // Analytics & Reports
            'customer.analytics.dashboard', 'customer.analytics.resume', 'customer.analytics.jobs', 'customer.analytics.learning',

            // Messaging & Notifications
            'customer.messages.view', 'customer.messages.send', 'customer.notifications.view',

            // Settings
            'customer.settings.profile', 'customer.settings.password', 'customer.settings.preferences',
            'customer.settings.notifications', 'customer.settings.privacy', 'customer.settings.two-factor',

            // Instructor Permissions
            'instructor.dashboard',

            // Profile & Brand Management
            'instructor.profile.view', 'instructor.profile.edit',
            'instructor.testimonials.view', 'instructor.testimonials.create', 'instructor.testimonials.edit', 'instructor.testimonials.delete',

            // Course Management
            'instructor.courses.view', 'instructor.courses.create', 'instructor.courses.edit', 'instructor.courses.delete',
            'instructor.chapters.view', 'instructor.chapters.create', 'instructor.chapters.edit', 'instructor.chapters.delete',
            'instructor.lessons.view', 'instructor.lessons.create', 'instructor.lessons.edit', 'instructor.lessons.delete',

            // Assessment & Content
            'instructor.assignments.view', 'instructor.assignments.create', 'instructor.assignments.edit', 'instructor.assignments.delete',
            'instructor.quizzes.view', 'instructor.quizzes.create', 'instructor.quizzes.edit', 'instructor.quizzes.delete',
            'instructor.certificates.view', 'instructor.certificates.create', 'instructor.certificates.edit', 'instructor.certificates.delete',

            // Student Management
            'instructor.students.view', 'instructor.students.manage',
            'instructor.progress.view', 'instructor.progress.track',
            'instructor.qna.view', 'instructor.qna.respond',

            // Analytics & Finance
            'instructor.analytics.view', 'instructor.earnings.view', 'instructor.payouts.view', 'instructor.payouts.request',

            // Vendor/Recruiter Permissions
            'vendor.dashboard',

            // Job Management
            'vendor.jobs.view', 'vendor.jobs.create', 'vendor.jobs.edit', 'vendor.jobs.delete',
            'vendor.applications.view', 'vendor.applications.manage', 'vendor.applications.download-resume',
            'vendor.interviews.view', 'vendor.interviews.create', 'vendor.interviews.edit', 'vendor.interviews.delete',

            // Candidate Management
            'vendor.candidates.view', 'vendor.candidates.shortlist', 'vendor.candidates.reject',
            'vendor.shortlist.view', 'vendor.shortlist.manage',
            'vendor.offers.view', 'vendor.offers.create', 'vendor.offers.edit', 'vendor.offers.delete',

            // Company Management
            'vendor.company.view', 'vendor.company.edit',
            'vendor.reviews.view', 'vendor.reviews.manage',
            'vendor.employees.view', 'vendor.employees.manage',

            // Analytics & Reports
            'vendor.analytics.view', 'vendor.reports.view', 'vendor.reports.generate',

            // Search & Communication
            'vendor.search.global', 'vendor.notifications.view', 'vendor.messages.view', 'vendor.messages.send',

            // AI Assistant & Import/Export
            'vendor.ai.query', 'vendor.import.candidates', 'vendor.import.jobs',

            // Settings
            'vendor.preferences.view', 'vendor.preferences.edit', 'vendor.security.view', 'vendor.security.edit',
        ];

        // Create all permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $this->createRolesAndAssignPermissions();

        // Create demo users
        $this->createDemoUsers();
    }

    private function createRolesAndAssignPermissions()
    {
        // Admin Role - Full access
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::where('name', 'like', 'admin.%')->get());

        // Customer Role
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
        $customerRole->syncPermissions(Permission::where('name', 'like', 'customer.%')->get());

        // Instructor Role
        $instructorRole = Role::firstOrCreate(['name' => 'instructor', 'guard_name' => 'web']);
        $instructorRole->syncPermissions(Permission::where('name', 'like', 'instructor.%')->get());

        // Vendor Role
        $vendorRole = Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $vendorRole->syncPermissions(Permission::where('name', 'like', 'vendor.%')->get());
    }

    private function createDemoUsers()
    {
        $adminRole = Role::where('name', 'admin')->first();
        $customerRole = Role::where('name', 'customer')->first();
        $instructorRole = Role::where('name', 'instructor')->first();
        $vendorRole = Role::where('name', 'vendor')->first();

        // Admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'wrappernetwork@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $adminUser->assignRole($adminRole);

        // Customer user
        $customerUser = User::firstOrCreate(
            ['email' => 'customer1@example.com'],
            [
                'name' => 'John Customer',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $customerUser->assignRole($customerRole);

        // Instructor user
        $instructorUser = User::firstOrCreate(
            ['email' => 'instructor1@example.com'],
            [
                'name' => 'Jane Instructor',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'expertise' => 'Web Development',
                'bio' => 'Experienced web developer and instructor',
                'experience_years' => 5,
            ]
        );
        $instructorUser->assignRole($instructorRole);

        // Vendor user
        $vendorUser = User::firstOrCreate(
            ['email' => 'vendor1@example.com'],
            [
                'name' => 'Tech Corp Recruiter',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'company_name' => 'Tech Corp',
                'company_size' => '100-500',
                'industry' => 'Technology',
                'website' => 'https://techcorp.com',
            ]
        );
        $vendorUser->assignRole($vendorRole);
    }
}
