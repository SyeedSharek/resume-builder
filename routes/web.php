<?php

use App\Http\Controllers\InstallerController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgetController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\Customer\ContactController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\JobController;
use App\Http\Controllers\Dashboard\CertificationController;
use App\Http\Controllers\Dashboard\EducationController;
use App\Http\Controllers\Dashboard\ExperienceController;
use App\Http\Controllers\Dashboard\PreviewController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\SkillController;
use App\Http\Controllers\Dashboard\SummaryController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Payment\PaymentController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\ResumePreviewController;

use Illuminate\Support\Facades\Route;
// Route::get('/', function () {
//     return view('welcome');
// });

// Installer routes - only accessible if not installed
Route::middleware(['installer_web'])->group(function () {
    Route::get('/install', [InstallerController::class, 'welcome'])->name('installer.welcome');
    Route::post('/install', [InstallerController::class, 'install'])->name('installer.install');
    Route::get('/install/complete', [InstallerController::class, 'complete'])->name('installer.complete');
});

// Debug route
Route::get('/install-debug', function() {
    return 'Installer routes are working. Lock file exists: ' . (file_exists(base_path('installed.lock')) ? 'Yes' : 'No');
});

Route::get('/', [\App\Http\Controllers\Frontend\LandingPageController::class, 'index'])->name('frontend.index');

// Dashboard
Route::prefix('customer')->middleware('customer.auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('customer.dashboard');
    Route::get('ai-dashboard', [CustomerController::class, 'aiDashboard'])->name('customer.ai_dashboard');
    Route::get('dashboard-list', [CustomerController::class, 'dashboardList'])->name('customer.dashboard_list');

    // Todo Management
    Route::post('todos', [\App\Http\Controllers\Customer\DashboardController::class, 'storeTodo'])->name('customer.todos.store');
    Route::post('todos/{id}/toggle', [\App\Http\Controllers\Customer\DashboardController::class, 'toggleTodo'])->name('customer.todos.toggle');
    Route::delete('todos/{id}', [\App\Http\Controllers\Customer\DashboardController::class, 'deleteTodo'])->name('customer.todos.delete');

    // Calendar Management
    Route::post('events', [\App\Http\Controllers\Customer\DashboardController::class, 'storeEvent'])->name('customer.events.store');
    Route::get('calendar/events', [\App\Http\Controllers\Customer\DashboardController::class, 'getCalendarEvents'])->name('customer.calendar.events');
    Route::delete('events/{id}', [\App\Http\Controllers\Customer\DashboardController::class, 'deleteEvent'])->name('customer.events.delete');

    // Resume Management
    Route::get('resumes', [\App\Http\Controllers\Customer\ResumeController::class, 'index'])->name('customer.resumes.index');


    Route::prefix('resume')->name('customer.resume.')->group(function () {
        Route::get('create', [\App\Http\Controllers\Customer\ResumeController::class, 'create'])->name('create');
        Route::post('store', [\App\Http\Controllers\Customer\ResumeController::class, 'store'])->name('store');
        Route::get('{id}/edit', [\App\Http\Controllers\Customer\ResumeController::class, 'edit'])->name('edit');
        Route::put('{id}', [\App\Http\Controllers\Customer\ResumeController::class, 'update'])->name('update');

        // Generic section routes for all resume sections
        Route::get('{id}/{section}', [\App\Http\Controllers\Customer\ResumeController::class, 'getSectionData'])->where('section', 'experience|education|skills|projects|certifications|languages|awards|references|publications|volunteering|hobbies');
        Route::post('{id}/{section}', [\App\Http\Controllers\Customer\ResumeController::class, 'storeSection'])->where('section', 'experience|education|skills|projects|certifications|languages|awards|references|publications|volunteering|hobbies');
        Route::get('{id}/{section}/{itemId}', [\App\Http\Controllers\Customer\ResumeController::class, 'getSection'])->where('section', 'experience|education|skills|projects|certifications|languages|awards|references|publications|volunteering|hobbies');
        Route::put('{id}/{section}/{itemId}', [\App\Http\Controllers\Customer\ResumeController::class, 'updateSection'])->where('section', 'experience|education|skills|projects|certifications|languages|awards|references|publications|volunteering|hobbies');
        Route::delete('{id}/{section}/{itemId}', [\App\Http\Controllers\Customer\ResumeController::class, 'deleteSection'])->where('section', 'experience|education|skills|projects|certifications|languages|awards|references|publications|volunteering|hobbies');
        Route::post('{id}/{section}/sort', [\App\Http\Controllers\Customer\ResumeController::class, 'updateSortOrder'])->where('section', 'experience|education|skills|projects|certifications|languages|awards|references|publications|volunteering|hobbies');

        Route::get('{id}/preview/{templateId?}', [\App\Http\Controllers\Customer\ResumeController::class, 'preview'])->name('preview');
        Route::get('{id}/download/{format?}', [\App\Http\Controllers\Customer\ResumeController::class, 'download'])->name('download');
        Route::put('{id}/template', [\App\Http\Controllers\Customer\ResumeController::class, 'changeTemplate'])->name('change.template');
        Route::post('{id}/duplicate', [\App\Http\Controllers\Customer\ResumeController::class, 'duplicate'])->name('duplicate');
        Route::delete('{id}', [\App\Http\Controllers\Customer\ResumeController::class, 'delete'])->name('delete');
    });

    Route::get('onboarding1', [CustomerController::class, 'onboarding1'])->name('customer.onboarding1');
    Route::get('onboarding2', [CustomerController::class, 'onboarding2'])->name('customer.onboarding2');
    Route::get('onboarding3', [CustomerController::class, 'onboarding3'])->name('customer.onboarding3');
    Route::get('onboarding4', [CustomerController::class, 'onboarding4'])->name('customer.onboarding4');
    Route::get('import-file', [CustomerController::class, 'importFile'])->name('customer.import_file');
    Route::get('linkdin-file', [CustomerController::class, 'linkdinFile'])->name('customer.linkdin_file');

    Route::get('contact', [ContactController::class, 'dashboardContact'])->name('customer.contact');
    Route::post('contact', [ContactController::class, 'updateProfile'])->name('customer.contact.update');


    // end routes for experiences
    // Jobs And Preview routes

    Route::prefix('jobs')->name('jobs.')->group(function () {
        Route::get('/', [JobController::class, 'index'])->name('index');
        Route::post('/', [JobController::class, 'store'])->name('store');
        Route::post('/reorder', [JobController::class, 'reorder'])->name('reorder');

        // Single project Jobs routes
        Route::prefix('{job}')->group(function () {
            Route::get('/', [JobController::class, 'show'])->name('show');
            Route::put('/', [JobController::class, 'update'])->name('update');
            Route::delete('/', [JobController::class, 'destroy'])->name('destroy');
        });
    });

});

// Public jobs routes (used by frontend views like header/footer)
// Route::get('jobs', [App\Http\Controllers\Dashboard\JobController::class, 'index'])->name('jobs.index');
Route::get('all-templates', [FrontendController::class, 'template'])->name('all_templates');
Route::get('about-us', [FrontendController::class, 'about'])->name('about_us');
// Pricing routes
Route::get('pricing', [\App\Http\Controllers\Customer\PricingController::class, 'index'])->name('subcription_price');
Route::get('pricing', [\App\Http\Controllers\Customer\PricingController::class, 'index'])->name('pricing.index');
Route::post('pricing/select', [\App\Http\Controllers\Customer\PricingController::class, 'selectPlan'])->name('pricing.select');
Route::get('contact-us', [FrontendController::class, 'contact'])->name('contact_us');
Route::post('contact-us', [\App\Http\Controllers\Customer\ContactController::class, 'store'])->name('contact_us.store');
Route::get('pricing-yearly', [FrontendController::class, 'pricingYearly'])->name('yearly_pricing');
Route::get('pages/{slug}', [FrontendController::class, 'showPage'])->name('page.show');

// Payment routes (public access)
Route::prefix('payment')->name('payment.')->group(function () {
    Route::get('billing-information', [PaymentController::class, 'billing'])->name('billing_information');
    Route::get('payment-details', [PaymentController::class, 'payDetails'])->name('payment_details');
    Route::get('review-pay', [PaymentController::class, 'reviewPay'])->name('review_pay');
    Route::get('review', [PaymentController::class, 'review'])->name('review');
    Route::get('thanks', [PaymentController::class, 'thanks'])->name('thanks');
});

// Customer Dashboard

// Authentication routes
Route::get('login', [LoginController::class, 'login'])->name('login');
Route::post('login', [LoginController::class, 'userLogin'])->name('user_login');

// Dashboard redirect
Route::get('dashboard', [\App\Http\Controllers\DashboardController::class, 'redirectToDashboard'])
    ->name('dashboard')
    ->middleware('auth');

// Registration routes
Route::get('register/customer', [AuthController::class, 'customerRegister'])->name('register.customer');
Route::post('register/customer', [AuthController::class, 'storeCustomer'])->name('register.customer.store');
Route::get('register/instructor', [AuthController::class, 'instructorRegister'])->name('register.instructor');
Route::post('register/instructor', [AuthController::class, 'storeInstructor'])->name('register.instructor.store');
Route::get('register/vendor', [AuthController::class, 'vendorRegister'])->name('register.vendor');
Route::post('register/vendor', [AuthController::class, 'storeVendor'])->name('register.vendor.store');

// Legacy route
Route::get('register', [AuthController::class, 'register'])->name('register');

// Logout (POST) - named route used by views
Route::post('logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('frontend.index');
})->name('logout');

// Forget
Route::get('reset-password', [ForgetController::class, 'resetPassword'])->name('reset_password');
Route::get('otp', [ForgetController::class, 'otp'])->name('forget_otp');
Route::get('forget-email', [ForgetController::class, 'forgetEmail'])->name('forget_email');

// routes/admin.php routes/customer.php routes/Instructor.php routes/vendor.php
require __DIR__ . '/admin.php';
require __DIR__ . '/customer.php';
require __DIR__ . '/Instructor.php';
require __DIR__ . '/vendor.php';

Route::get('resume/{Rid}/style/{Sid}', [ResumePreviewController::class, 'resumePreview'])->name('resume_preview');
Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::post('courses/{course}/enroll', [App\Http\Controllers\Customer\EnrollmentController::class, 'enroll'])
    ->name('courses.enroll')
    ->middleware('auth');

// ajax routes
//get-templates
Route::get('get-templates', [ResumeController::class, 'getTemplates'])->name('get_templates');
Route::get('templates/{id}/preview', [ResumeController::class, 'preview'])->name('templates.preview');
Route::get('templates/{id}/preview', [ResumeController::class, 'templatePreview'])->name('template_preview');
Route::get('templates/{id}/html', [ResumeController::class, 'templateHtmlPreview'])->name('templateHtmlPreview');

// Public Resume Share
Route::get('resume/share/{token}', [\App\Http\Controllers\Customer\ResumeController::class, 'share'])->name('resume.share');

// Public Cover Letter Share
Route::get('cover-letter/public/{id}', [\App\Http\Controllers\Customer\CoverLetterController::class, 'publicShare'])->name('cover-letter.public');

// L5-Swagger routes are automatically registered by the service provider

// AI Test Route
Route::get('/test-ai', function () {
    return view('test-ai');
})->name('test.ai');

// Test routes
require __DIR__ . '/test.php';
require __DIR__ . '/test-duplicate.php';
