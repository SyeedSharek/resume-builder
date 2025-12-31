<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Setting;

class TestSettings extends Command
{
    protected $signature = 'test:settings';
    protected $description = 'Test settings functionality';

    public function handle()
    {
        $this->info('Testing Settings Routes and Views...');
        
        $routes = [
            'admin.settings.general-information.index',
            'admin.settings.branding-media.index',
            'admin.settings.contact-information.index',
            'admin.settings.seo-analytics.index',
            'admin.settings.email-smtp-notifications.index',
            'admin.settings.payment-gateway-settings.index',
            'admin.settings.user-authentication-settings.index',
            'admin.settings.security-privacy.index',
            'admin.settings.localization-regional-settings.index',
            'admin.settings.performance-caching.index',
        ];
        
        foreach ($routes as $route) {
            try {
                $url = route($route);
                $this->info("✓ Route exists: {$route} -> {$url}");
            } catch (\Exception $e) {
                $this->error("✗ Route missing: {$route}");
            }
        }
        
        $views = [
            'backend.admin.settings.general-information.index',
            'backend.admin.settings.branding-media.index',
            'backend.admin.settings.contact-information.index',
            'backend.admin.settings.seo-analytics.index',
            'backend.admin.settings.email-smtp-notifications.index',
            'backend.admin.settings.payment-gateway-settings.index',
            'backend.admin.settings.user-authentication-settings.index',
            'backend.admin.settings.security-privacy.index',
            'backend.admin.settings.localization-regional-settings.index',
            'backend.admin.settings.performance-caching.index',
        ];
        
        foreach ($views as $view) {
            if (view()->exists($view)) {
                $this->info("✓ View exists: {$view}");
            } else {
                $this->error("✗ View missing: {$view}");
            }
        }
        
        // Test settings data
        $allSettings = Setting::getAllSettings();
        $this->info('✓ Total settings: ' . count($allSettings));
        
        $this->info('Settings test completed!');
    }
}