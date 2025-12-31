<?php

use App\Http\Controllers\Vendor\AIAssistantController;
use App\Http\Controllers\Vendor\AnalyticsController;
use App\Http\Controllers\Vendor\ApplicationController;
use App\Http\Controllers\Vendor\CandidateController;
use App\Http\Controllers\Vendor\CompanyController;
use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\EmployeeController;
use App\Http\Controllers\Vendor\HelpController;
use App\Http\Controllers\Vendor\ImportController;
use App\Http\Controllers\Vendor\InterviewController;
use App\Http\Controllers\Vendor\JobController;
use App\Http\Controllers\Vendor\MessageController;
use App\Http\Controllers\Vendor\NotificationController;
use App\Http\Controllers\Vendor\OfferController;
use App\Http\Controllers\Vendor\PreferenceController;
use App\Http\Controllers\Vendor\ReportController;
use App\Http\Controllers\Vendor\ReviewController;
use App\Http\Controllers\Vendor\SearchController;
use App\Http\Controllers\Vendor\SecurityController;
use App\Http\Controllers\Vendor\ShortlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('recruiter')->middleware(['auth', 'vendor'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('vendor.dashboard');

    // Job Management
    Route::get('jobs/data', [JobController::class, 'data'])->name('vendor.jobs.data');
    Route::resource('jobs', JobController::class)->names('vendor.jobs');

    Route::get('applications/data', [ApplicationController::class, 'data'])->name('vendor.applications.data');
    Route::post('applications/{application}/schedule-interview', [ApplicationController::class, 'scheduleInterview'])->name('vendor.applications.schedule-interview');
    Route::post('applications/{application}/send-message', [ApplicationController::class, 'sendMessage'])->name('vendor.applications.send-message');
    Route::get('applications/{application}/download-resume', [ApplicationController::class, 'downloadResume'])->name('vendor.applications.download-resume');
    Route::resource('applications', ApplicationController::class)->names('vendor.applications');

    Route::get('interviews/data', [InterviewController::class, 'data'])->name('vendor.interviews.data');
    Route::post('interviews/{interview}/reschedule', [InterviewController::class, 'reschedule'])->name('vendor.interviews.reschedule');
    Route::post('interviews/{interview}/send-reminder', [InterviewController::class, 'sendReminder'])->name('vendor.interviews.send-reminder');
    Route::post('interviews/{interview}/generate-meeting-link', [InterviewController::class, 'generateMeetingLink'])->name('vendor.interviews.generate-meeting-link');
    Route::post('interviews/{interview}/save-checklist', [InterviewController::class, 'saveChecklist'])->name('vendor.interviews.save-checklist');
    Route::post('interviews/{interview}/update-notes', [InterviewController::class, 'updateNotes'])->name('vendor.interviews.update-notes');
    Route::resource('interviews', InterviewController::class)->names('vendor.interviews');

    // Candidate Management
    Route::get('candidates/data', [CandidateController::class, 'data'])->name('vendor.candidates.data');
    Route::post('candidates/{candidate}/shortlist', [CandidateController::class, 'shortlist'])->name('vendor.candidates.shortlist');
    Route::post('candidates/{candidate}/reject', [CandidateController::class, 'reject'])->name('vendor.candidates.reject');
    Route::post('candidates/{candidate}/send-message', [CandidateController::class, 'sendMessage'])->name('vendor.candidates.send-message');
    Route::get('candidates/{candidate}/download-resume', [CandidateController::class, 'downloadResume'])->name('vendor.candidates.download-resume');
    Route::resource('candidates', CandidateController::class)->names('vendor.candidates');

    Route::get('shortlist/data', [ShortlistController::class, 'data'])->name('vendor.shortlist.data');
    Route::post('shortlist/{shortlist}/hire', [ShortlistController::class, 'hire'])->name('vendor.shortlist.hire');
    Route::post('shortlist/{shortlist}/remove', [ShortlistController::class, 'remove'])->name('vendor.shortlist.remove');
    Route::post('shortlist/bulk-action', [ShortlistController::class, 'bulkAction'])->name('vendor.shortlist.bulk-action');
    Route::resource('shortlist', ShortlistController::class)->names('vendor.shortlist');

    Route::get('offers/data', [OfferController::class, 'data'])->name('vendor.offers.data');
    Route::post('offers/{offer}/withdraw', [OfferController::class, 'withdraw'])->name('vendor.offers.withdraw');
    Route::post('offers/{offer}/send-email', [OfferController::class, 'sendEmail'])->name('vendor.offers.send-email');
    Route::resource('offers', OfferController::class)->names('vendor.offers');

    // Company Management
    Route::get('company/data', [CompanyController::class, 'data'])->name('vendor.company.data');
    Route::resource('company', CompanyController::class)->names('vendor.company');

    Route::get('reviews/data', [ReviewController::class, 'data'])->name('vendor.reviews.data');
    Route::post('reviews/{review}/approve', [ReviewController::class, 'approve'])->name('vendor.reviews.approve');
    Route::post('reviews/{review}/reject', [ReviewController::class, 'reject'])->name('vendor.reviews.reject');
    Route::resource('reviews', ReviewController::class)->names('vendor.reviews');

    Route::get('employees/data', [EmployeeController::class, 'data'])->name('vendor.employees.data');
    Route::resource('employees', EmployeeController::class)->names('vendor.employees');

    // Analytics & Reports
    Route::get('analytics/data', [AnalyticsController::class, 'data'])->name('vendor.analytics.data');
    Route::resource('analytics', AnalyticsController::class)->names('vendor.analytics');

    Route::get('reports/data', [ReportController::class, 'data'])->name('vendor.reports.data');
    Route::post('reports/generate', [ReportController::class, 'generate'])->name('vendor.reports.generate');
    Route::resource('reports', ReportController::class)->names('vendor.reports');

    // Search & Filters
    Route::get('search', [SearchController::class, 'index'])->name('vendor.search');
    Route::post('search/global', [SearchController::class, 'globalSearch'])->name('vendor.search.global');

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('vendor.notifications.index');
    Route::post('notifications/mark-read', [NotificationController::class, 'markAsRead'])->name('vendor.notifications.mark-read');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('vendor.notifications.mark-all-read');

    // Messages
    Route::get('messages', [MessageController::class, 'index'])->name('vendor.messages.index');
    Route::post('messages/send', [MessageController::class, 'send'])->name('vendor.messages.send');
    Route::get('messages/{conversation}', [MessageController::class, 'show'])->name('vendor.messages.show');

    // AI Assistant
    Route::post('ai-assistant/query', [AIAssistantController::class, 'query'])->name('vendor.ai.query');
    Route::get('ai-assistant/suggestions', [AIAssistantController::class, 'suggestions'])->name('vendor.ai.suggestions');

    // Import/Export
    Route::post('import/candidates', [ImportController::class, 'candidates'])->name('vendor.import.candidates');
    Route::post('import/jobs', [ImportController::class, 'jobs'])->name('vendor.import.jobs');
    Route::get('export/template/{type}', [ImportController::class, 'downloadTemplate'])->name('vendor.import.template');

    // Settings & Support
    Route::get('preferences', [PreferenceController::class, 'index'])->name('vendor.preferences');
    Route::post('preferences', [\App\Http\Controllers\Vendor\PreferenceController::class, 'update'])->name('vendor.preferences.update');
    Route::get('security', [\App\Http\Controllers\Vendor\SecurityController::class, 'index'])->name('vendor.security');
    Route::post('security/password', [\App\Http\Controllers\Vendor\SecurityController::class, 'updatePassword'])->name('vendor.security.password');
    Route::get('help', [\App\Http\Controllers\Vendor\HelpController::class, 'index'])->name('vendor.help');
});
