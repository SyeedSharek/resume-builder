<?php

use App\Http\Controllers\Customer\AIAssistantController;
use App\Http\Controllers\Customer\AnalyticsController;
use App\Http\Controllers\Customer\ApplicationController;
use App\Http\Controllers\Customer\CertificateController;
use App\Http\Controllers\Customer\CertificationController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\ContactController;
use App\Http\Controllers\Customer\CourseController;
use App\Http\Controllers\Customer\CoverLetterController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\EducationController;
use App\Http\Controllers\Customer\EnrollmentController;
use App\Http\Controllers\Customer\ExperienceController;
use App\Http\Controllers\Customer\JobController;
use App\Http\Controllers\Customer\LearningController;
use App\Http\Controllers\Customer\MessagingController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\PreviewController;
use App\Http\Controllers\Customer\PricingController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ProjectController;
use App\Http\Controllers\Customer\PurchaseController;
use App\Http\Controllers\Customer\ResignationLetterController;
use App\Http\Controllers\Customer\ResumeController;
use App\Http\Controllers\Customer\SettingsController;
use App\Http\Controllers\Customer\SkillController;
use App\Http\Controllers\Customer\SubscriptionController;
use App\Http\Controllers\Customer\SummaryController;
use Illuminate\Support\Facades\Route;

// If there are other Payment controllers under different namespaces, import them with aliases when needed.

/*
|--------------------------------------------------------------------------
| Customer Routes (standardized)
|--------------------------------------------------------------------------
|
| Consolidated customer routes under a single prefix/as/middleware group.
|
*/

Route::prefix('customer')->as('customer.')->middleware(['auth', 'customer'])->group(function () {
    // Dashboard / frontend pages
    Route::post('logout', [CustomerController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('dashboard-list', [CustomerController::class, 'dashboardList'])->name('dashboard_list');

    Route::get('onboarding1', [CustomerController::class, 'onboarding1'])->name('onboarding1');
    Route::get('onboarding2', [CustomerController::class, 'onboarding2'])->name('onboarding2');
    Route::get('onboarding3', [CustomerController::class, 'onboarding3'])->name('onboarding3');
    Route::get('onboarding4', [CustomerController::class, 'onboarding4'])->name('onboarding4');
    Route::get('import-file', [CustomerController::class, 'importFile'])->name('import_file');
    Route::get('linkdin-file', [CustomerController::class, 'linkdinFile'])->name('linkdin_file');

    // Backend customer dashboard
    Route::get('backend-dashboard', [DashboardController::class, 'index'])->name('backend.dashboard');

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::post('/avatar', [ProfileController::class, 'uploadAvatar'])->name('avatar.upload');
        Route::delete('/avatar', [ProfileController::class, 'deleteAvatar'])->name('avatar.delete');
        Route::get('/export', [ProfileController::class, 'export'])->name('export');
    });

    // Settings (for sidebar direct link)
    Route::get('settings', [SettingsController::class, 'index'])->name('settings');
    // Settings group (account management)
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::post('/profile', [SettingsController::class, 'updateProfile'])->name('profile.update');
        Route::post('/password', [SettingsController::class, 'updatePassword'])->name('password.update');
        Route::post('/preferences', [SettingsController::class, 'updatePreferences'])->name('preferences.update');
        Route::post('/notifications', [SettingsController::class, 'updateNotificationSettings'])->name('notifications.update');
        Route::post('/privacy', [SettingsController::class, 'updatePrivacySettings'])->name('privacy.update');
        Route::get('/export-data', [SettingsController::class, 'exportData'])->name('export.data');
        Route::get('/two-factor', [SettingsController::class, 'twoFactorAuth'])->name('two.factor');
        Route::post('/two-factor/enable', [SettingsController::class, 'enableTwoFactor'])->name('two.factor.enable');
        Route::post('/two-factor/disable', [SettingsController::class, 'disableTwoFactor'])->name('two.factor.disable');
        Route::get('/connected-accounts', [SettingsController::class, 'connectedAccounts'])->name('connected.accounts');
        Route::delete('/connected-accounts/{provider}', [SettingsController::class, 'disconnectAccount'])->name('disconnect.account');
        Route::delete('/account', [SettingsController::class, 'deleteAccount'])->name('delete.account');
    });

    // Experiences
    Route::prefix('experiences')->name('experiences.')->group(function () {
        Route::get('/', [ExperienceController::class, 'index'])->name('index');
        Route::post('/', [ExperienceController::class, 'store'])->name('store');
        Route::post('/reorder', [ExperienceController::class, 'reorder'])->name('reorder');

        Route::prefix('{experience}')->group(function () {
            Route::get('/', [ExperienceController::class, 'show'])->name('show');
            Route::put('/', [ExperienceController::class, 'update'])->name('update');
            Route::delete('/', [ExperienceController::class, 'destroy'])->name('destroy');
        });
    });

    // Education routes
    Route::prefix('educations')->name('educations.')->group(function () {
        Route::get('/', [EducationController::class, 'index'])->name('index');
        Route::post('/', [EducationController::class, 'store'])->name('store');
        Route::post('/reorder', [EducationController::class, 'reorder'])->name('reorder');

        Route::prefix('{education}')->group(function () {
            Route::get('/', [EducationController::class, 'show'])->name('show');
            Route::put('/', [EducationController::class, 'update'])->name('update');
            Route::delete('/', [EducationController::class, 'destroy'])->name('destroy');
        });
    });

    // Contact
    Route::get('contact', [ContactController::class, 'dashboardContact'])->name('contact');
    Route::post('contact', [ContactController::class, 'updateProfile'])->name('contact.update');

    // Certifications
    Route::prefix('certifications')->name('certifications.')->group(function () {
        Route::get('/', [CertificationController::class, 'index'])->name('index');
        Route::post('/', [CertificationController::class, 'store'])->name('store');
        Route::post('/reorder', [CertificationController::class, 'reorder'])->name('reorder');

        Route::prefix('{certification}')->group(function () {
            Route::get('/', [CertificationController::class, 'show'])->name('show');
            Route::put('/', [CertificationController::class, 'update'])->name('update');
            Route::delete('/', [CertificationController::class, 'destroy'])->name('destroy');
        });
    });

    // Skills
    Route::prefix('skills')->name('skills.')->group(function () {
        Route::get('/', [SkillController::class, 'index'])->name('index');
        Route::get('/suggestions', [SkillController::class, 'suggestions'])->name('suggestions');
        Route::post('/', [SkillController::class, 'store'])->name('store');
        Route::post('/reorder', [SkillController::class, 'reorder'])->name('reorder');

        Route::prefix('{skill}')->group(function () {
            Route::get('/', [SkillController::class, 'show'])->name('show');
            Route::put('/', [SkillController::class, 'update'])->name('update');
            Route::delete('/', [SkillController::class, 'destroy'])->name('destroy');
        });
    });

    // Projects
    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::post('/reorder', [ProjectController::class, 'reorder'])->name('reorder');

        Route::prefix('{project}')->group(function () {
            Route::get('/', [ProjectController::class, 'show'])->name('show');
            Route::put('/', [ProjectController::class, 'update'])->name('update');
            Route::delete('/', [ProjectController::class, 'destroy'])->name('destroy');
        });
    });

    // Summaries
    Route::prefix('summaries')->name('summaries.')->group(function () {
        Route::get('/', [SummaryController::class, 'index'])->name('index');
        Route::post('/', [SummaryController::class, 'store'])->name('store');
        Route::post('/reorder', [SummaryController::class, 'reorder'])->name('reorder');

        Route::prefix('{summary}')->group(function () {
            Route::get('/', [SummaryController::class, 'show'])->name('show');
            Route::put('/', [SummaryController::class, 'update'])->name('update');
            Route::delete('/', [SummaryController::class, 'destroy'])->name('destroy');
        });
    });

    // Finished / Preview
    Route::prefix('finished')->name('finished.')->group(function () {
        Route::get('/', [PreviewController::class, 'index'])->name('index');
        Route::post('/', [PreviewController::class, 'store'])->name('store');
        Route::post('/reorder', [PreviewController::class, 'reorder'])->name('reorder');

        Route::prefix('{finish}')->group(function () {
            Route::get('/', [PreviewController::class, 'show'])->name('show');
            Route::put('/', [PreviewController::class, 'update'])->name('update');
            Route::delete('/', [PreviewController::class, 'destroy'])->name('destroy');
        });
    });

    // Applications
    Route::prefix('applications')->name('applications.')->group(function () {
        Route::get('/', [ApplicationController::class, 'index'])->name('index');
        Route::get('/search', [ApplicationController::class, 'search'])->name('search');
        Route::get('/filter', [ApplicationController::class, 'filter'])->name('filter');
        Route::get('/export', [ApplicationController::class, 'export'])->name('export');
        Route::get('/{id}', [ApplicationController::class, 'show'])->name('show');
        Route::delete('/{id}', [ApplicationController::class, 'destroy'])->name('destroy');
    });

    // Courses
    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/', [CourseController::class, 'index'])->name('index');
        Route::get('/{id}', [CourseController::class, 'show'])->name('show');
        Route::post('/{id}/enroll', [CourseController::class, 'enroll'])->name('enroll');
    });

    // Certificates
    Route::prefix('certificates')->name('certificates.')->group(function () {
        Route::get('/', [CertificateController::class, 'index'])->name('index');
        Route::get('/search', [CertificateController::class, 'search'])->name('search');
        Route::get('/export', [CertificateController::class, 'export'])->name('export');
        Route::get('/{id}', [CertificateController::class, 'show'])->name('show');
        Route::get('/{id}/download', [CertificateController::class, 'download'])->name('download');
    });

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/search', [OrderController::class, 'search'])->name('search');
        Route::get('/{id}', [OrderController::class, 'show'])->name('show');
        Route::get('/{id}/invoice', [OrderController::class, 'invoice'])->name('invoice');
        Route::get('/{id}/download-invoice', [OrderController::class, 'downloadInvoice'])->name('download.invoice');
        Route::post('/{id}/reorder', [OrderController::class, 'reorder'])->name('reorder');
        Route::post('/{id}/cancel', [OrderController::class, 'cancel'])->name('cancel');
    });

    // Jobs
    Route::prefix('jobs')->name('jobs.')->group(function () {
        Route::get('/', [JobController::class, 'index'])->name('index');
        Route::get('/search', [JobController::class, 'search'])->name('search');
        Route::get('/filter', [JobController::class, 'filter'])->name('filter');
        Route::get('/alerts', [JobController::class, 'alerts'])->name('alerts');
        Route::post('/alerts', [JobController::class, 'createAlert'])->name('alerts.create');
        Route::delete('/alerts/{id}', [JobController::class, 'deleteAlert'])->name('alerts.delete');
        Route::get('/saved', [JobController::class, 'savedJobs'])->name('saved');
        Route::get('/applied', [JobController::class, 'appliedJobs'])->name('applied');
        Route::get('/interviews', [JobController::class, 'interviewJobs'])->name('interviews');
        Route::get('/rejected', [JobController::class, 'rejectedJobs'])->name('rejected');

        Route::post('/{job}/save', [JobController::class, 'saveJob'])->name('save');
        Route::delete('/{job}/unsave', [JobController::class, 'unsaveJob'])->name('unsave');
        Route::post('/{job}/apply', [JobController::class, 'applyJob'])->name('apply');
        Route::post('/{job}/interview', [JobController::class, 'interviewJob'])->name('interview');
        Route::post('/{job}/reject', [JobController::class, 'rejectJob'])->name('reject');

        Route::prefix('{job}')->whereNumber('job')->group(function () {
            Route::get('/', [JobController::class, 'show'])->name('show');
        });
    });

    // Subscriptions
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/', [SubscriptionController::class, 'index'])->name('index');
        Route::get('/current', [SubscriptionController::class, 'current'])->name('current');
        Route::get('/history', [SubscriptionController::class, 'history'])->name('history');
        Route::get('/invoices', [SubscriptionController::class, 'invoices'])->name('invoices');
        Route::get('/invoices/{invoice}/download', [SubscriptionController::class, 'downloadInvoice'])->name('invoices.download');
        Route::post('/cancel', [SubscriptionController::class, 'cancel'])->name('cancel');
    });

    // Checkout
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/process', [CheckoutController::class, 'process'])->name('process');
        Route::get('/success', [CheckoutController::class, 'success'])->name('success');
        Route::get('/cancel', [CheckoutController::class, 'cancel'])->name('cancel');
    });

    // Payments (customer)
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/history', [CustomerPaymentController::class, 'history'])->name('history');
        Route::post('/webhook', [CustomerPaymentController::class, 'webhook'])->name('webhook');
    });

    // Enrollments
    Route::prefix('enrollments')->name('enrollments.')->group(function () {
        Route::get('/', [EnrollmentController::class, 'index'])->name('index');
        Route::get('/search', [EnrollmentController::class, 'search'])->name('search');
        Route::get('/export', [EnrollmentController::class, 'export'])->name('export');
        Route::get('/{enrollment}', [EnrollmentController::class, 'show'])->name('show');
        Route::delete('/{enrollment}', [EnrollmentController::class, 'unenroll'])->name('unenroll');
    });

    // Payment (billing pages)
    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('billing-information', [CustomerPaymentController::class, 'billing'])->name('billing_information');
        Route::get('payment-details', [CustomerPaymentController::class, 'payDetails'])->name('payment_details');
        Route::get('review-pay', [CustomerPaymentController::class, 'reviewPay'])->name('review_pay');
        Route::get('review', [CustomerPaymentController::class, 'review'])->name('review');
        Route::get('thanks', [CustomerPaymentController::class, 'thanks'])->name('thanks');
    });

    // Todos
    Route::prefix('todos')->name('todos.')->group(function () {
        Route::get('/', [DashboardController::class, 'getTodos'])->name('index');
        Route::post('/', [DashboardController::class, 'storeTodo'])->name('store');
        Route::post('/{id}/toggle', [DashboardController::class, 'toggleTodo'])->name('toggle');
        Route::delete('/{id}', [DashboardController::class, 'deleteTodo'])->name('delete');
    });

    // Calendar Events
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [DashboardController::class, 'getCalendarEvents'])->name('index');
        Route::post('/', [DashboardController::class, 'storeEvent'])->name('store');
        Route::delete('/{id}', [DashboardController::class, 'deleteEvent'])->name('delete');
    });

    Route::get('calendar/events', [DashboardController::class, 'getCalendarEvents'])->name('calendar.events');

    // Resume Management
    Route::prefix('resumes')->name('resumes.')->group(function () {
        Route::get('/', [ResumeController::class, 'index'])->name('index');
        Route::get('/api', [ResumeController::class, 'apiIndex'])->name('api');
        Route::get('/create', [ResumeController::class, 'create'])->name('create');
        Route::post('/', [ResumeController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ResumeController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ResumeController::class, 'update'])->name('update');
        Route::delete('/{id}', [ResumeController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/change-template', [ResumeController::class, 'changeTemplate'])->name('change.template');
        Route::get('/{id}/download/{format?}', [ResumeController::class, 'download'])->name('download');
        Route::get('/{id}/preview/{templateId?}', [ResumeController::class, 'preview'])->name('preview');
        Route::get('/{id}/template/{templateId}', [ResumeController::class, 'getTemplate'])->name('template');
    });

    // Legacy resume routes for backward compatibility
    Route::prefix('resume')->name('resume.')->group(function () {
        Route::get('/', [ResumeController::class, 'index'])->name('index');
        Route::get('/create', [ResumeController::class, 'create'])->name('create');
        Route::post('/store', [ResumeController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ResumeController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ResumeController::class, 'update'])->name('update');
        Route::delete('/{id}', [ResumeController::class, 'delete'])->name('delete');
        Route::get('/{id}/download/{format?}', [ResumeController::class, 'download'])->name('download');
        Route::get('/{id}/preview/{templateId?}', [ResumeController::class, 'preview'])->name('preview');
        // Public share route
        Route::get('/share/{token}', [ResumeController::class, 'share'])->name('share');
    });

    // AI Assistant
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::post('/generate-summary', [AIAssistantController::class, 'generateSummary'])->name('generate.summary');
        Route::post('/optimize-experience', [AIAssistantController::class, 'optimizeExperience'])->name('optimize.experience');
        Route::post('/scan-ats', [AIAssistantController::class, 'scanATS'])->name('scan.ats');
        Route::post('/recommend-skills', [AIAssistantController::class, 'recommendSkills'])->name('recommend.skills');
        Route::post('/generate-cover-letter', [AIAssistantController::class, 'generateCoverLetter'])->name('generate.cover_letter');
        Route::post('/analyze-resume', [AIAssistantController::class, 'analyzeResume'])->name('analyze.resume');
    });

    // Cover Letters
    Route::prefix('cover-letters')->name('cover-letters.')->group(function () {
        Route::get('/', [CoverLetterController::class, 'index'])->name('index');
        Route::get('/api', [CoverLetterController::class, 'apiIndex'])->name('api');
        Route::get('/create', [CoverLetterController::class, 'create'])->name('create');
        Route::post('/', [CoverLetterController::class, 'store'])->name('store');

        // Specific ID-based routes (must come before generic {id} routes)
        Route::post('/{id}/duplicate', [CoverLetterController::class, 'duplicate'])->name('duplicate');
        Route::get('/{id}/edit', [CoverLetterController::class, 'edit'])->name('edit');
        Route::get('/{id}/download', [CoverLetterController::class, 'download'])->name('download');
        Route::get('/{id}/preview/{templateId?}', [CoverLetterController::class, 'preview'])->name('preview');

        // Generic ID routes (must come last)
        Route::get('/{id}', [CoverLetterController::class, 'show'])->name('show');
        Route::put('/{id}', [CoverLetterController::class, 'update'])->name('update');
        Route::delete('/{id}', [CoverLetterController::class, 'destroy'])->name('destroy');
    });

    // Resignation Letters
    Route::prefix('resignation-letters')->name('resignation-letters.')->group(function () {
        Route::get('/', [ResignationLetterController::class, 'index'])->name('index');
        Route::get('/create', [ResignationLetterController::class, 'create'])->name('create');
        Route::post('/', [ResignationLetterController::class, 'store'])->name('store');
        Route::get('/{id}', [ResignationLetterController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ResignationLetterController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ResignationLetterController::class, 'update'])->name('update');
        Route::delete('/{id}', [ResignationLetterController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/duplicate', [ResignationLetterController::class, 'duplicate'])->name('duplicate');
    });

    // Course Purchase
    Route::prefix('purchase')->name('purchase.')->group(function () {
        Route::get('/course/{courseId}', [PurchaseController::class, 'checkout'])->name('checkout');
        Route::post('/course/{courseId}', [PurchaseController::class, 'process'])->name('process');
        Route::get('/success/{orderId}', [PurchaseController::class, 'success'])->name('success');



    });

    // Learning Management System
    Route::prefix('learning')->name('learning.')->group(function () {
        Route::get('/my-courses', [LearningController::class, 'myCourses'])->name('my.courses');
        Route::get('/study/{courseId}', [LearningController::class, 'study'])->name('study');
        Route::get('/study/{courseId}/lesson/{lessonId}', [LearningController::class, 'lesson'])->name('lesson');
        Route::post('/study/{courseId}/lesson/{lessonId}/complete', [LearningController::class, 'completeLesson'])->name('lesson.complete');
        Route::get('/study/{courseId}/lesson/{lessonId}/quiz', [LearningController::class, 'quiz'])->name('quiz');
        Route::post('/study/{courseId}/lesson/{lessonId}/quiz', [LearningController::class, 'submitQuiz'])->name('quiz.submit');
    });

    // Analytics & Reports
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index');
        Route::get('/dashboard', [AnalyticsController::class, 'dashboard'])->name('dashboard');
        Route::get('/resume', [AnalyticsController::class, 'resumeAnalytics'])->name('resume');
        Route::get('/jobs', [AnalyticsController::class, 'jobAnalytics'])->name('jobs');
        Route::get('/learning', [AnalyticsController::class, 'learningAnalytics'])->name('learning');
        Route::get('/export', [AnalyticsController::class, 'export'])->name('export');
    });

    // Messaging System
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessagingController::class, 'index'])->name('index');
        Route::get('/unread-count', [MessagingController::class, 'getUnreadCount'])->name('unread.count');
        Route::get('/recent', [MessagingController::class, 'getRecentMessages'])->name('recent');
        Route::get('/search-users', [MessagingController::class, 'searchUsers'])->name('search.users');
        Route::post('/start', [MessagingController::class, 'startConversation'])->name('start');
        Route::post('/', [MessagingController::class, 'store'])->name('store');
        Route::get('/{id}', [MessagingController::class, 'show'])->name('show');
        Route::post('/{id}/send', [MessagingController::class, 'sendMessage'])->name('send');
        Route::post('/{id}/mark-read', [MessagingController::class, 'markAsRead'])->name('mark.read');
        Route::delete('/{id}', [MessagingController::class, 'deleteConversation'])->name('delete');
    });

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unread.count');
        Route::get('/recent', [NotificationController::class, 'getRecent'])->name('recent');
        Route::post('/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('mark.read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark.all.read');
        Route::delete('/{id}', [NotificationController::class, 'delete'])->name('delete');
        Route::delete('/', [NotificationController::class, 'deleteAll'])->name('delete.all');
        Route::get('/preferences', [NotificationController::class, 'getPreferences'])->name('preferences');
        Route::post('/preferences', [NotificationController::class, 'updatePreferences'])->name('preferences.update');
    });

    // Account Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::post('/profile', [SettingsController::class, 'updateProfile'])->name('profile.update');
        Route::post('/password', [SettingsController::class, 'updatePassword'])->name('password.update');
        Route::post('/preferences', [SettingsController::class, 'updatePreferences'])->name('preferences.update');
        Route::post('/notifications', [SettingsController::class, 'updateNotificationSettings'])->name('notifications.update');
        Route::post('/privacy', [SettingsController::class, 'updatePrivacySettings'])->name('privacy.update');
        Route::get('/export-data', [SettingsController::class, 'exportData'])->name('export.data');
        Route::get('/two-factor', [SettingsController::class, 'twoFactorAuth'])->name('two.factor');
        Route::post('/two-factor/enable', [SettingsController::class, 'enableTwoFactor'])->name('two.factor.enable');
        Route::post('/two-factor/disable', [SettingsController::class, 'disableTwoFactor'])->name('two.factor.disable');
        Route::get('/connected-accounts', [SettingsController::class, 'connectedAccounts'])->name('connected.accounts');
        Route::delete('/connected-accounts/{provider}', [SettingsController::class, 'disconnectAccount'])->name('disconnect.account');
        Route::delete('/account', [SettingsController::class, 'deleteAccount'])->name('delete.account');
    });

});

// Logout route (outside customer middleware but inside auth)
Route::post('logout', [CustomerController::class, 'logout'])->name('logout')->middleware('auth');

// Public resume sharing route (outside auth middleware)
Route::get('resume/share/{token}', [ResumeController::class, 'share'])->name('resume.share');

// Public pricing routes (accessible without authentication)
Route::prefix('pricing')->name('pricing.')->group(function () {
    Route::get('/', [PricingController::class, 'index'])->name('index');
    Route::post('/select', [PricingController::class, 'selectPlan'])->name('select');
});

