# Routes Documentation - AI CV Maker

## Route Structure Overview

The AI CV Maker application uses **6 route files** organized by user roles and functionality, providing a clean separation of concerns and role-based access control.

### Route Files Organization
- **`web.php`** - Public routes, authentication, frontend
- **`admin.php`** - Administrative panel routes  
- **`customer.php`** - Customer dashboard and profile management
- **`vendor.php`** - Employer/recruiter functionality
- **`instructor.php`** - Course instructor management
- **`console.php`** - Artisan commands

## Route Naming Convention

### Naming Pattern
```
{role}.{resource}.{action}
```

### Examples
```php
// Admin routes
Route::name('admin.users.index')
Route::name('admin.courses.create')
Route::name('admin.settings.update')

// Customer routes  
Route::name('customer.dashboard')
Route::name('customer.resumes.store')
Route::name('customer.jobs.apply')

// Public routes
Route::name('frontend.index')
Route::name('courses.show')
Route::name('jobs.search')
```

## Public Routes (web.php)

### Frontend & Landing Pages
```php
GET  /                          frontend.index              # Homepage
GET  /about-us                  about_us                    # About page
GET  /pricing                   subcription_price           # Pricing page
GET  /pricing-yearly            yearly_pricing              # Yearly pricing
GET  /contact-us                contact_us                  # Contact page
POST /contact-us                contact_us.store            # Contact form submission
GET  /all-templates             all_templates               # Resume templates
GET  /pages/{slug}              page.show                   # Dynamic pages
```

### Authentication Routes
```php
# Login & Registration
GET  /login                     login                       # Login form
POST /user/login                user_login                  # Login processing
GET  /register                  register                    # General registration
GET  /register/customer         register.customer           # Customer registration
POST /register/customer         register.customer.store     # Customer registration processing
GET  /register/instructor       register.instructor         # Instructor registration  
POST /register/instructor       register.instructor.store   # Instructor registration processing
GET  /register/vendor           register.vendor             # Vendor registration
POST /register/vendor           register.vendor.store       # Vendor registration processing

# Password Reset
GET  /reset-password            reset_password              # Password reset form
GET  /otp                       forget_otp                  # OTP verification
GET  /forget-email              forget_email                # Forgot email form

# Logout
POST /logout                    logout                      # User logout
```

### Public Course & Job Routes
```php
# Courses
GET  /courses                   courses.index               # Course listing
GET  /courses/{course}          courses.show                # Course details
POST /courses/{course}/enroll   courses.enroll              # Course enrollment (auth required)

# Resume Templates
GET  /get-templates             get_templates               # AJAX template loading
GET  /templates/{id}/preview    templates.preview           # Template preview
GET  /templates/{template}/preview  template_preview        # Template preview (alt)
GET  /templates/{template}/html templateHtmlPreview         # HTML template preview

# Resume Preview
GET  /resume/{Rid}/style/{Sid}  resume_preview              # Resume preview with style
```

### Payment Routes
```php
GET  /payment/billing-information    payment.billing_information    # Billing form
GET  /payment/payment-details        payment.payment_details        # Payment details
GET  /payment/review-pay             payment.review_pay             # Payment review
GET  /payment/review                 payment.review                 # Order review
GET  /payment/thanks                 payment.thanks                 # Payment success
```

## Admin Routes (admin.php)

### Dashboard & Analytics
```php
GET  /admin                     admin.dashboard             # Admin dashboard
GET  /admin/analytics           admin.analytics             # Analytics overview
GET  /admin/search              admin.search                # Global search
```

### User Management
```php
# Users
GET    /admin/users             admin.users.index           # User listing
GET    /admin/users/create      admin.users.create          # Create user form
POST   /admin/users             admin.users.store           # Store new user
GET    /admin/users/{user}      admin.users.show            # User details
GET    /admin/users/{user}/edit admin.users.edit            # Edit user form
PUT    /admin/users/{user}      admin.users.update          # Update user
DELETE /admin/users/{user}      admin.users.destroy         # Delete user

# User Actions
GET    /admin/users/export      admin.users.export          # Export users
GET    /admin/users-list        admin.users.list            # AJAX user list
POST   /admin/users/bulk-action admin.users.bulk-action     # Bulk operations
GET    /admin/users/{user}/view admin.users.view            # View user profile
POST   /admin/users/{user}/reset-password admin.users.reset-password # Reset password
POST   /admin/users/{user}/change-role     admin.users.change-role    # Change user role
POST   /admin/users/{user}/activate        admin.users.activate       # Activate user
POST   /admin/users/{user}/suspend         admin.users.suspend        # Suspend user

# Roles
GET    /admin/roles             admin.roles.index           # Role listing
POST   /admin/roles             admin.roles.store           # Create role
GET    /admin/roles/{role}/edit admin.roles.edit            # Edit role
PUT    /admin/roles/{role}      admin.roles.update          # Update role
DELETE /admin/roles/{role}      admin.roles.destroy         # Delete role
GET    /admin/roles/export      admin.roles.export          # Export roles
GET    /admin/roles-list        admin.roles.list            # AJAX role list
POST   /admin/roles/bulk-action admin.roles.bulk-action     # Bulk role operations
```

### Financial Management
```php
# Revenue
GET    /admin/revenue           admin.revenue.index         # Revenue overview
GET    /admin/revenue/create    admin.revenue.create        # Add revenue entry
POST   /admin/revenue           admin.revenue.store         # Store revenue
GET    /admin/revenue/{revenue}/edit admin.revenue.edit     # Edit revenue
PUT    /admin/revenue/{revenue} admin.revenue.update        # Update revenue
DELETE /admin/revenue/{revenue} admin.revenue.destroy       # Delete revenue
GET    /admin/revenue/export    admin.revenue.export        # Export revenue data
GET    /admin/revenue-list      admin.revenue.list          # AJAX revenue list

# Payouts
GET    /admin/payouts           admin.payouts.index         # Payout listing
POST   /admin/payouts           admin.payouts.store         # Create payout
GET    /admin/payouts/{payout}/edit admin.payouts.edit      # Edit payout
PUT    /admin/payouts/{payout}  admin.payouts.update        # Update payout
DELETE /admin/payouts/{payout}  admin.payouts.destroy       # Delete payout
POST   /admin/payouts/{payout}/approve   admin.payouts.approve      # Approve payout
POST   /admin/payouts/{payout}/reject    admin.payouts.reject       # Reject payout
POST   /admin/payouts/{payout}/mark-paid admin.payouts.mark-paid    # Mark as paid

# Invoices
GET    /admin/invoices          admin.invoices.index        # Invoice listing
POST   /admin/invoices          admin.invoices.store        # Create invoice
GET    /admin/invoices/{invoice}/edit admin.invoices.edit   # Edit invoice
PUT    /admin/invoices/{invoice} admin.invoices.update      # Update invoice
DELETE /admin/invoices/{invoice} admin.invoices.destroy     # Delete invoice
POST   /admin/invoices/{invoice}/mark-paid admin.invoices.mark-paid # Mark invoice paid

# Refunds
GET    /admin/refunds           admin.refunds.index         # Refund listing
POST   /admin/refunds           admin.refunds.store         # Create refund
GET    /admin/refunds/{refund}/edit admin.refunds.edit      # Edit refund
PUT    /admin/refunds/{refund}  admin.refunds.update        # Update refund
DELETE /admin/refunds/{refund}  admin.refunds.destroy       # Delete refund
POST   /admin/refunds/{refund}/approve admin.refunds.approve # Approve refund
POST   /admin/refunds/{refund}/reject  admin.refunds.reject  # Reject refund
```

### AI Tools & Configuration
```php
# AI Tools
GET    /admin/ai-tools          admin.ai-tools.index        # AI tools listing
POST   /admin/ai-tools          admin.ai-tools.store        # Create AI tool
GET    /admin/ai-tools/{tool}/edit admin.ai-tools.edit      # Edit AI tool
PUT    /admin/ai-tools/{tool}   admin.ai-tools.update       # Update AI tool
DELETE /admin/ai-tools/{tool}   admin.ai-tools.destroy      # Delete AI tool
GET    /admin/ai-tools/export   admin.ai-tools.export       # Export AI tools
GET    /admin/ai-tools-list     admin.ai-tools.list         # AJAX AI tools list

# API Keys
GET    /admin/api-keys          admin.api-keys.index        # API keys listing
POST   /admin/api-keys          admin.api-keys.store        # Create API key
GET    /admin/api-keys/{key}/edit admin.api-keys.edit       # Edit API key
PUT    /admin/api-keys/{key}    admin.api-keys.update       # Update API key
DELETE /admin/api-keys/{key}    admin.api-keys.destroy      # Delete API key

# AI Quotas
GET    /admin/ai-quotas         admin.ai-quotas.index       # AI quotas listing
POST   /admin/ai-quotas         admin.ai-quotas.store       # Create quota
GET    /admin/ai-quotas/{quota}/edit admin.ai-quotas.edit   # Edit quota
PUT    /admin/ai-quotas/{quota} admin.ai-quotas.update      # Update quota
DELETE /admin/ai-quotas/{quota} admin.ai-quotas.destroy     # Delete quota
```

### Subscription Management
```php
# Plans
GET    /admin/plans             admin.plans.index           # Subscription plans
POST   /admin/plans             admin.plans.store           # Create plan
GET    /admin/plans/{plan}/edit admin.plans.edit            # Edit plan
PUT    /admin/plans/{plan}      admin.plans.update          # Update plan
DELETE /admin/plans/{plan}      admin.plans.destroy         # Delete plan

# Subscriptions
GET    /admin/subscriptions     admin.subscriptions.index   # User subscriptions
GET    /admin/subscriptions/{subscription} admin.subscriptions.show # Subscription details
PUT    /admin/subscriptions/{subscription} admin.subscriptions.update # Update subscription

# Pricing
GET    /admin/pricing           admin.pricing.index         # Pricing management
POST   /admin/pricing           admin.pricing.store         # Create pricing
PUT    /admin/pricing/{pricing} admin.pricing.update        # Update pricing
```

### System Settings
```php
# General Settings
GET  /admin/settings/general-information          admin.settings.general-information.index
PUT  /admin/settings/general-information          admin.settings.general-information.update

# Branding & Media
GET  /admin/settings/branding-media               admin.settings.branding-media.index
PUT  /admin/settings/branding-media               admin.settings.branding-media.update

# Contact Information
GET  /admin/settings/contact-information          admin.settings.contact-information.index
PUT  /admin/settings/contact-information          admin.settings.contact-information.update

# SEO & Analytics
GET  /admin/settings/seo-analytics                admin.settings.seo-analytics.index
PUT  /admin/settings/seo-analytics                admin.settings.seo-analytics.update

# Email & SMTP
GET  /admin/settings/email-smtp-notifications     admin.settings.email-smtp-notifications.index
PUT  /admin/settings/email-smtp-notifications     admin.settings.email-smtp-notifications.update

# Payment Gateway
GET  /admin/settings/payment-gateway-settings     admin.settings.payment-gateway-settings.index
PUT  /admin/settings/payment-gateway-settings     admin.settings.payment-gateway-settings.update

# User Authentication
GET  /admin/settings/user-authentication-settings admin.settings.user-authentication-settings.index
PUT  /admin/settings/user-authentication-settings admin.settings.user-authentication-settings.update

# Security & Privacy
GET  /admin/settings/security-privacy             admin.settings.security-privacy.index
PUT  /admin/settings/security-privacy             admin.settings.security-privacy.update

# Localization
GET  /admin/settings/localization-regional-settings admin.settings.localization-regional-settings.index
PUT  /admin/settings/localization-regional-settings admin.settings.localization-regional-settings.update

# Performance & Caching
GET  /admin/settings/performance-caching          admin.settings.performance-caching.index
PUT  /admin/settings/performance-caching          admin.settings.performance-caching.update
```

### Content Management
```php
# Content Approval
GET    /admin/content-approval  admin.content-approval.index # Content moderation
POST   /admin/content-approval  admin.content-approval.store # Approve content
DELETE /admin/content-approval/{content} admin.content-approval.destroy # Reject content

# Reports
GET    /admin/reports           admin.reports.index         # System reports
GET    /admin/reports/{report}  admin.reports.show          # View report

# Messages
GET    /admin/messages          admin.messages.index        # System messages
POST   /admin/messages          admin.messages.store        # Send message
GET    /admin/messages/{message} admin.messages.show        # View message

# Support
GET    /admin/support           admin.support.index         # Support tickets
POST   /admin/support           admin.support.store         # Create ticket
GET    /admin/support/{ticket}  admin.support.show          # View ticket
PUT    /admin/support/{ticket}  admin.support.update        # Update ticket
```

### System Monitoring
```php
# System Health
GET  /admin/system-health       admin.system-health.index   # System status

# Activity Logs
GET  /admin/activity-logs       admin.activity-logs.index   # Activity monitoring
GET  /admin/activity-logs/{log} admin.activity-logs.show    # View activity details

# Profile Management
GET  /admin/profile             admin.profile.show          # Admin profile
PUT  /admin/profile             admin.profile.update        # Update profile
```

## Customer Routes (customer.php)

### Dashboard & Profile
```php
GET  /customer/dashboard        customer.dashboard          # Customer dashboard
GET  /customer/ai-dashboard     customer.ai_dashboard       # AI-powered dashboard
GET  /customer/dashboard-list   customer.dashboard_list     # Dashboard list view

# Profile Management
GET  /customer/contact          customer.contact            # Contact information
POST /customer/contact          customer.contact.update     # Update contact info
```

### Onboarding Process
```php
GET  /customer/onboarding1      customer.onboarding1        # Onboarding step 1
GET  /customer/onboarding2      customer.onboarding2        # Onboarding step 2
GET  /customer/onboarding3      customer.onboarding3        # Onboarding step 3
GET  /customer/onboarding4      customer.onboarding4        # Onboarding step 4
GET  /customer/import-file      customer.import_file        # File import
GET  /customer/linkdin-file     customer.linkdin_file       # LinkedIn import
```

### Resume Builder
```php
# Experiences
GET    /customer/experiences    experiences.index           # Experience listing
POST   /customer/experiences    experiences.store           # Add experience
POST   /customer/experiences/reorder experiences.reorder    # Reorder experiences
GET    /customer/experiences/{experience} experiences.show  # View experience
PUT    /customer/experiences/{experience} experiences.update # Update experience
DELETE /customer/experiences/{experience} experiences.destroy # Delete experience

# Education
GET    /customer/educations     educations.index            # Education listing
POST   /customer/educations     educations.store            # Add education
POST   /customer/educations/reorder educations.reorder      # Reorder education
GET    /customer/educations/{education} educations.show     # View education
PUT    /customer/educations/{education} educations.update   # Update education
DELETE /customer/educations/{education} educations.destroy  # Delete education

# Skills
GET    /customer/skills         skills.index                # Skills listing
POST   /customer/skills         skills.store                # Add skill
POST   /customer/skills/reorder skills.reorder              # Reorder skills
GET    /customer/skills/{skill} skills.show                 # View skill
PUT    /customer/skills/{skill} skills.update               # Update skill
DELETE /customer/skills/{skill} skills.destroy              # Delete skill

# Projects
GET    /customer/projects       projects.index              # Projects listing
POST   /customer/projects       projects.store              # Add project
POST   /customer/projects/reorder projects.reorder          # Reorder projects
GET    /customer/projects/{project} projects.show           # View project
PUT    /customer/projects/{project} projects.update         # Update project
DELETE /customer/projects/{project} projects.destroy        # Delete project

# Certifications
GET    /customer/certifications certifications.index       # Certifications listing
POST   /customer/certifications certifications.store       # Add certification
POST   /customer/certifications/reorder certifications.reorder # Reorder certifications
GET    /customer/certifications/{certification} certifications.show # View certification
PUT    /customer/certifications/{certification} certifications.update # Update certification
DELETE /customer/certifications/{certification} certifications.destroy # Delete certification

# Summaries
GET    /customer/summaries      summaries.index             # Summaries listing
POST   /customer/summaries      summaries.store             # Add summary
POST   /customer/summaries/reorder summaries.reorder        # Reorder summaries
GET    /customer/summaries/{summary} summaries.show         # View summary
PUT    /customer/summaries/{summary} summaries.update       # Update summary
DELETE /customer/summaries/{summary} summaries.destroy      # Delete summary
```

### Resume Finalization
```php
# Finish & Preview
GET    /customer/finished       finished.index              # Resume preview
POST   /customer/finished       finished.store              # Finalize resume
POST   /customer/finished/reorder finished.reorder          # Reorder sections
GET    /customer/finished/{finish} finished.show            # View finished resume
PUT    /customer/finished/{finish} finished.update          # Update finished resume
DELETE /customer/finished/{finish} finished.destroy         # Delete finished resume
```

### Job Management
```php
# Jobs
GET    /customer/jobs           jobs.index                  # Job listings
POST   /customer/jobs           jobs.store                  # Apply for job
POST   /customer/jobs/reorder   jobs.reorder                # Reorder applications
GET    /customer/jobs/{job}     jobs.show                   # View job application
PUT    /customer/jobs/{job}     jobs.update                 # Update application
DELETE /customer/jobs/{job}     jobs.destroy                # Delete application
```

## Vendor Routes (vendor.php)

### Vendor Dashboard
```php
GET  /vendor/dashboard          vendor.dashboard            # Vendor dashboard
GET  /vendor/analytics          vendor.analytics            # Hiring analytics
```

### Company Management
```php
GET  /vendor/company/profile    vendor.company.profile      # Company profile
PUT  /vendor/company/profile    vendor.company.update       # Update company
GET  /vendor/company/settings   vendor.company.settings     # Company settings
```

### Job Management
```php
# Job Listings
GET    /vendor/jobs             vendor.jobs.index           # Job listings
GET    /vendor/jobs/create      vendor.jobs.create          # Create job form
POST   /vendor/jobs             vendor.jobs.store           # Store job
GET    /vendor/jobs/{job}       vendor.jobs.show            # View job
GET    /vendor/jobs/{job}/edit  vendor.jobs.edit            # Edit job form
PUT    /vendor/jobs/{job}       vendor.jobs.update          # Update job
DELETE /vendor/jobs/{job}       vendor.jobs.destroy         # Delete job

# Job Applications
GET    /vendor/applications     vendor.applications.index   # Application management
GET    /vendor/applications/{application} vendor.applications.show # View application
PUT    /vendor/applications/{application} vendor.applications.update # Update status
POST   /vendor/applications/{application}/shortlist vendor.applications.shortlist # Shortlist candidate
POST   /vendor/applications/{application}/reject   vendor.applications.reject    # Reject application

# Interviews
GET    /vendor/interviews       vendor.interviews.index     # Interview scheduling
POST   /vendor/interviews       vendor.interviews.store     # Schedule interview
GET    /vendor/interviews/{interview} vendor.interviews.show # View interview
PUT    /vendor/interviews/{interview} vendor.interviews.update # Update interview
DELETE /vendor/interviews/{interview} vendor.interviews.destroy # Cancel interview

# Offers
GET    /vendor/offers           vendor.offers.index         # Job offers
POST   /vendor/offers           vendor.offers.store         # Create offer
GET    /vendor/offers/{offer}   vendor.offers.show          # View offer
PUT    /vendor/offers/{offer}   vendor.offers.update        # Update offer
DELETE /vendor/offers/{offer}   vendor.offers.destroy       # Withdraw offer
```

### Candidate Management
```php
GET  /vendor/candidates         vendor.candidates.index     # Candidate database
GET  /vendor/candidates/{candidate} vendor.candidates.show  # Candidate profile
POST /vendor/candidates/{candidate}/contact vendor.candidates.contact # Contact candidate
POST /vendor/candidates/bulk-action vendor.candidates.bulk  # Bulk operations
```

## Instructor Routes (instructor.php)

### Instructor Dashboard
```php
GET  /instructor/dashboard      instructor.dashboard        # Instructor dashboard
GET  /instructor/analytics      instructor.analytics        # Course analytics
GET  /instructor/earnings       instructor.earnings         # Earnings overview
```

### Course Management
```php
# Courses
GET    /instructor/courses      instructor.courses.index    # Course listing
GET    /instructor/courses/create instructor.courses.create # Create course form
POST   /instructor/courses      instructor.courses.store    # Store course
GET    /instructor/courses/{course} instructor.courses.show # View course
GET    /instructor/courses/{course}/edit instructor.courses.edit # Edit course
PUT    /instructor/courses/{course} instructor.courses.update # Update course
DELETE /instructor/courses/{course} instructor.courses.destroy # Delete course

# Chapters
GET    /instructor/courses/{course}/chapters instructor.chapters.index # Chapter management
POST   /instructor/courses/{course}/chapters instructor.chapters.store # Add chapter
GET    /instructor/chapters/{chapter}/edit instructor.chapters.edit    # Edit chapter
PUT    /instructor/chapters/{chapter} instructor.chapters.update       # Update chapter
DELETE /instructor/chapters/{chapter} instructor.chapters.destroy      # Delete chapter

# Lessons
GET    /instructor/chapters/{chapter}/lessons instructor.lessons.index  # Lesson management
POST   /instructor/chapters/{chapter}/lessons instructor.lessons.store  # Add lesson
GET    /instructor/lessons/{lesson}/edit instructor.lessons.edit        # Edit lesson
PUT    /instructor/lessons/{lesson} instructor.lessons.update           # Update lesson
DELETE /instructor/lessons/{lesson} instructor.lessons.destroy          # Delete lesson

# Quizzes
GET    /instructor/courses/{course}/quizzes instructor.quizzes.index    # Quiz management
POST   /instructor/courses/{course}/quizzes instructor.quizzes.store    # Create quiz
GET    /instructor/quizzes/{quiz}/edit instructor.quizzes.edit          # Edit quiz
PUT    /instructor/quizzes/{quiz} instructor.quizzes.update             # Update quiz
DELETE /instructor/quizzes/{quiz} instructor.quizzes.destroy            # Delete quiz

# Assignments
GET    /instructor/courses/{course}/assignments instructor.assignments.index # Assignment management
POST   /instructor/courses/{course}/assignments instructor.assignments.store # Create assignment
GET    /instructor/assignments/{assignment}/edit instructor.assignments.edit # Edit assignment
PUT    /instructor/assignments/{assignment} instructor.assignments.update    # Update assignment
DELETE /instructor/assignments/{assignment} instructor.assignments.destroy   # Delete assignment
```

### Student Management
```php
# Enrollments
GET  /instructor/students       instructor.students.index   # Student management
GET  /instructor/students/{student} instructor.students.show # Student profile
POST /instructor/students/{student}/message instructor.students.message # Message student

# Submissions
GET  /instructor/submissions    instructor.submissions.index # Assignment submissions
GET  /instructor/submissions/{submission} instructor.submissions.show # View submission
PUT  /instructor/submissions/{submission} instructor.submissions.grade # Grade submission

# Certificates
GET  /instructor/certificates   instructor.certificates.index # Certificate management
POST /instructor/certificates/{enrollment}/issue instructor.certificates.issue # Issue certificate
```

### Financial Management
```php
# Earnings
GET  /instructor/earnings/overview instructor.earnings.overview # Earnings dashboard
GET  /instructor/earnings/history instructor.earnings.history   # Earnings history
GET  /instructor/earnings/reports instructor.earnings.reports   # Earnings reports

# Payouts
GET  /instructor/payouts        instructor.payouts.index     # Payout requests
POST /instructor/payouts        instructor.payouts.request   # Request payout
GET  /instructor/payouts/{payout} instructor.payouts.show    # View payout status
```

## API Routes (Future Implementation)

### Authentication API
```php
POST /api/v1/auth/login         api.auth.login              # API login
POST /api/v1/auth/register      api.auth.register           # API registration
POST /api/v1/auth/logout        api.auth.logout             # API logout
POST /api/v1/auth/refresh       api.auth.refresh            # Token refresh
```

### Resume API
```php
GET    /api/v1/resumes          api.resumes.index           # List resumes
POST   /api/v1/resumes          api.resumes.store           # Create resume
GET    /api/v1/resumes/{resume} api.resumes.show            # Get resume
PUT    /api/v1/resumes/{resume} api.resumes.update          # Update resume
DELETE /api/v1/resumes/{resume} api.resumes.destroy         # Delete resume
```

### Job API
```php
GET    /api/v1/jobs             api.jobs.index              # List jobs
GET    /api/v1/jobs/{job}       api.jobs.show               # Get job details
POST   /api/v1/jobs/{job}/apply api.jobs.apply              # Apply for job
```

### Course API
```php
GET    /api/v1/courses          api.courses.index           # List courses
GET    /api/v1/courses/{course} api.courses.show            # Get course details
POST   /api/v1/courses/{course}/enroll api.courses.enroll   # Enroll in course
```

## Middleware Groups

### Web Middleware
```php
'web' => [
    \App\Http\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \App\Http\Middleware\VerifyCsrfToken::class,
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
],
```

### API Middleware
```php
'api' => [
    \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    'throttle:api',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
],
```

### Custom Middleware
```php
'admin' => \App\Http\Middleware\AdminMiddleware::class,
'customer.auth' => \App\Http\Middleware\CustomerAuthMiddleware::class,
'vendor' => \App\Http\Middleware\VendorMiddleware::class,
'instructor' => \App\Http\Middleware\InstructorMiddleware::class,
'subscription' => \App\Http\Middleware\SubscriptionMiddleware::class,
```

## Route Model Binding

### Implicit Binding
```php
Route::get('/users/{user}', function (User $user) {
    return $user;
});
```

### Explicit Binding
```php
Route::model('user', User::class);
Route::bind('user', function ($value) {
    return User::where('id', $value)->firstOrFail();
});
```

### Custom Key Binding
```php
public function getRouteKeyName()
{
    return 'slug';
}
```

## Rate Limiting

### Throttle Configuration
```php
// Global API throttling
Route::middleware('throttle:60,1')->group(function () {
    // API routes
});

// Login throttling
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Heavy operations throttling
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/resumes/{resume}/analyze', [AIController::class, 'analyze']);
});
```

## Route Caching

### Production Optimization
```bash
# Cache routes for production
php artisan route:cache

# Clear route cache
php artisan route:clear

# List all routes
php artisan route:list

# Filter routes by name
php artisan route:list --name=admin

# Filter routes by method
php artisan route:list --method=POST
```

## Security Considerations

### CSRF Protection
```php
// All POST, PUT, PATCH, DELETE routes automatically protected
// Exclude API routes from CSRF
protected $except = [
    'api/*',
    'webhooks/*'
];
```

### Route Protection
```php
// Role-based protection
Route::middleware(['auth', 'admin'])->group(function () {
    // Admin routes
});

// Subscription-based protection
Route::middleware(['auth', 'subscription:premium'])->group(function () {
    // Premium features
});
```

### Input Validation
```php
// Form request validation
Route::post('/resumes', [ResumeController::class, 'store'])
    ->middleware('validated:CreateResumeRequest');
```

For additional route information, see the [Frontend Documentation](FRONTEND.md) and [API Integration Guide](API.md).