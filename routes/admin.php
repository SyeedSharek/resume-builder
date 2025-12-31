<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AiToolController;
use App\Http\Controllers\Admin\ApiKeyController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\AiQuotaController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RevenueController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\EnvironmentController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\LocalizationController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\SystemHealthController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\ResumeTemplateController;
use App\Http\Controllers\Admin\ContentApprovalController;
use App\Http\Controllers\Admin\GeneralSettingsController;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard & Analytics
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/revenue-data', [DashboardController::class, 'getRevenueData'])->name('revenue.data');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/search', [SearchController::class, 'index'])->name('search');

    // User Management - specific routes before resource
    Route::get('/roles/export', [RoleController::class, 'export'])->name('roles.export');
    Route::get('/roles-list', [RoleController::class, 'getRoles'])->name('roles.list');
    Route::post('/roles/bulk-action', [RoleController::class, 'bulkAction'])->name('roles.bulk-action');
    Route::resource('roles', RoleController::class);

    // Subscription Management - specific routes before resource
    Route::get('/plans/export', [PlanController::class, 'export'])->name('plans.export');
    Route::get('/plans-list', [PlanController::class, 'getPlans'])->name('plans.list');
    Route::post('/plans/bulk-action', [PlanController::class, 'bulkAction'])->name('plans.bulk-action');
    Route::resource('plans', PlanController::class);

    Route::get('/subscriptions/export', [SubscriptionController::class, 'export'])->name('subscriptions.export');
    Route::post('/subscriptions/bulk-action', [SubscriptionController::class, 'bulkAction'])->name('subscriptions.bulk-action');
    Route::post('/subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    Route::post('/subscriptions/{subscription}/renew', [SubscriptionController::class, 'renew'])->name('subscriptions.renew');
    Route::resource('subscriptions', SubscriptionController::class);
    Route::resource('pricing', PricingController::class);

    // AI Tools & Configuration - specific routes before resource
    Route::get('/ai-tools/export', [AiToolController::class, 'export'])->name('ai-tools.export');
    Route::get('/ai-tools-list', [AiToolController::class, 'getAiTools'])->name('ai-tools.list');
    Route::post('/ai-tools/bulk-action', [AiToolController::class, 'bulkAction'])->name('ai-tools.bulk-action');
    Route::resource('ai-tools', AiToolController::class);

    Route::get('/api-keys/export', [ApiKeyController::class, 'export'])->name('api-keys.export');
    Route::get('/api-keys-list', [ApiKeyController::class, 'getApiKeys'])->name('api-keys.list');
    Route::post('/api-keys/bulk-action', [ApiKeyController::class, 'bulkAction'])->name('api-keys.bulk-action');
    Route::resource('api-keys', ApiKeyController::class);

    Route::get('/ai-quotas/export', [AiQuotaController::class, 'export'])->name('ai-quotas.export');
    Route::get('/ai-quotas-list', [AiQuotaController::class, 'getAiQuotas'])->name('ai-quotas.list');
    Route::post('/ai-quotas/bulk-action', [AiQuotaController::class, 'bulkAction'])->name('ai-quotas.bulk-action');
    Route::resource('ai-quotas', AiQuotaController::class);

    // Financial Management - specific routes before resource
    Route::get('/revenue/export', [RevenueController::class, 'export'])->name('revenue.export');
    Route::get('/revenue-list', [RevenueController::class, 'getRevenues'])->name('revenue.list');
    Route::post('/revenue/bulk-action', [RevenueController::class, 'bulkAction'])->name('revenue.bulk-action');
    Route::resource('revenue', RevenueController::class);

    Route::get('/payouts/export', [PayoutController::class, 'export'])->name('payouts.export');
    Route::get('/payouts-list', [PayoutController::class, 'getPayouts'])->name('payouts.list');
    Route::post('/payouts/bulk-action', [PayoutController::class, 'bulkAction'])->name('payouts.bulk-action');
    Route::post('/payouts/{payout}/approve', [PayoutController::class, 'approve'])->name('payouts.approve');
    Route::post('/payouts/{payout}/reject', [PayoutController::class, 'reject'])->name('payouts.reject');
    Route::post('/payouts/{payout}/mark-paid', [PayoutController::class, 'markPaid'])->name('payouts.mark-paid');
    Route::resource('payouts', PayoutController::class);
    // Invoice Management - specific routes before resource
    Route::get('/invoices/export', [InvoiceController::class, 'export'])->name('invoices.export');
    Route::get('/invoices-list', [InvoiceController::class, 'getInvoices'])->name('invoices.list');
    Route::post('/invoices/bulk-action', [InvoiceController::class, 'bulkAction'])->name('invoices.bulk-action');
    Route::post('/invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
    Route::resource('invoices', InvoiceController::class);
    Route::resource('messages', MessageController::class);
    // Route::resource('settings', SettingController::class);

    Route::get('/refunds/export', [RefundController::class, 'export'])->name('refunds.export');
    Route::get('/refunds-list', [RefundController::class, 'getRefunds'])->name('refunds.getRefunds');
    Route::post('/refunds/bulk-action', [RefundController::class, 'bulkAction'])->name('refunds.bulk-action');
    Route::post('/refunds/{refund}/approve', [RefundController::class, 'approve'])->name('refunds.approve');
    Route::post('/refunds/{refund}/reject', [RefundController::class, 'reject'])->name('refunds.reject');
    Route::resource('refunds', RefundController::class);

    // Resume Management
  // Route for previewing a resume template
Route::get('/resumes/preview/{template}', [ResumeTemplateController::class, 'previewHtml'])
    ->name('resumes.template.previewHtml');
    Route::get('/resumes/templates/export', [ResumeTemplateController::class, 'export'])->name('resumes.template.export');
    Route::post('/resumes/templates/bulk-action', [ResumeTemplateController::class, 'bulkAction'])->name('resumes.template.bulk-action');
    Route::resource('resumes/template', ResumeTemplateController::class, ['as' => 'resumes']);


    // Website Content Management
    Route::get('/landing-page-content', [\App\Http\Controllers\Admin\LandingPageContentController::class, 'index'])->name('landing-page-content.index');
    Route::get('/landing-page-content/{section}/edit', [\App\Http\Controllers\Admin\LandingPageContentController::class, 'edit'])->name('landing-page-content.edit');
    Route::put('/landing-page-content/{section}', [\App\Http\Controllers\Admin\LandingPageContentController::class, 'update'])->name('landing-page-content.update');

    Route::get('/about-content', [\App\Http\Controllers\Admin\AboutContentController::class, 'index'])->name('about-content.index');
    Route::get('/about-content/{section}/edit', [\App\Http\Controllers\Admin\AboutContentController::class, 'edit'])->name('about-content.edit');
    Route::put('/about-content/{section}', [\App\Http\Controllers\Admin\AboutContentController::class, 'update'])->name('about-content.update');

    Route::get('/templates-page-content', [\App\Http\Controllers\Admin\TemplatesPageContentController::class, 'index'])->name('templates-page-content.index');
    Route::get('/templates-page-content/{section}/edit', [\App\Http\Controllers\Admin\TemplatesPageContentController::class, 'edit'])->name('templates-page-content.edit');
    Route::put('/templates-page-content/{section}', [\App\Http\Controllers\Admin\TemplatesPageContentController::class, 'update'])->name('templates-page-content.update');

    // Content Moderation
    Route::post('/testimonials/bulk-action', [TestimonialController::class, 'bulkAction'])->name('testimonials.bulk-action');
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('content-approval', ContentApprovalController::class);
    Route::resource('reports', ReportController::class);

    Route::resource('payment-gateways', PaymentGatewayController::class);
    Route::resource('localization', LocalizationController::class);
    Route::resource('environment', EnvironmentController::class)->only(['index', 'update']);

    // Settings
    // Settings Routes
    Route::prefix('settings')->group(function () {

        // General Information
        Route::get('/general-information', [SettingController::class, 'generalInformationIndex'])
            ->name('settings.general-information.index');
        Route::put('/general-information', [SettingController::class, 'generalInformationUpdate'])
            ->name('settings.general-information.update');

        // Branding & Media
        Route::get('/branding-media', [SettingController::class, 'brandingMediaIndex'])
            ->name('settings.branding-media.index');
        Route::put('/branding-media', [SettingController::class, 'brandingMediaUpdate'])
            ->name('settings.branding-media.update');

        // Contact Information
        Route::get('/contact-information', [SettingController::class, 'contactInformationIndex'])
            ->name('settings.contact-information.index');
        Route::put('/contact-information', [SettingController::class, 'contactInformationUpdate'])
            ->name('settings.contact-information.update');

        // SEO & Analytics
        Route::get('/seo-analytics', [SettingController::class, 'seoAnalyticsIndex'])
            ->name('settings.seo-analytics.index');
        Route::put('/seo-analytics', [SettingController::class, 'seoAnalyticsUpdate'])
            ->name('settings.seo-analytics.update');

        // Email & SMTP
        Route::get('/email-smtp-notifications', [SettingController::class, 'emailSmtpIndex'])
            ->name('settings.email-smtp-notifications.index');
        Route::put('/email-smtp-notifications', [SettingController::class, 'emailSmtpUpdate'])
            ->name('settings.email-smtp-notifications.update');

        // Payment Gateway
        Route::get('/payment-gateway-settings', [SettingController::class, 'paymentGatewayIndex'])
            ->name('settings.payment-gateway-settings.index');
        Route::put('/payment-gateway-settings', [SettingController::class, 'paymentGatewayUpdate'])
            ->name('settings.payment-gateway-settings.update');

        // User Authentication
        Route::get('/user-authentication-settings', [SettingController::class, 'userAuthIndex'])
            ->name('settings.user-authentication-settings.index');
        Route::put('/user-authentication-settings', [SettingController::class, 'userAuthUpdate'])
            ->name('settings.user-authentication-settings.update');

        // Security & Privacy
        Route::get('/security-privacy', [SettingController::class, 'securityPrivacyIndex'])
            ->name('settings.security-privacy.index');
        Route::put('/security-privacy', [SettingController::class, 'securityPrivacyUpdate'])
            ->name('settings.security-privacy.update');

        // Localization & Regional
        Route::get('/localization-regional-settings', [SettingController::class, 'localizationIndex'])
            ->name('settings.localization-regional-settings.index');
        Route::put('/localization-regional-settings', [SettingController::class, 'localizationUpdate'])
            ->name('settings.localization-regional-settings.update');

        // Performance & Caching
        Route::get('/performance-caching', [SettingController::class, 'performanceIndex'])
            ->name('settings.performance-caching.index');
        Route::put('/performance-caching', [SettingController::class, 'performanceUpdate'])
            ->name('settings.performance-caching.update');
    });

    // System Health
    Route::resource('system-health', SystemHealthController::class)->only(['index']);
    Route::resource('activity-logs', ActivityLogController::class)->only(['index', 'show']);
    Route::resource('support', SupportController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});


Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Users - specific routes before resource
    Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
    Route::get('/users-list', [UserController::class, 'getUsers'])->name('users.list');
    Route::post('/users/bulk-action', [UserController::class, 'bulkAction'])->name('users.bulk-action');
    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('/users/{user}/change-role', [UserController::class, 'changeRole'])->name('users.change-role');
    Route::post('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::post('/users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');

    // Users resource routes
    Route::resource('users', UserController::class);
});
