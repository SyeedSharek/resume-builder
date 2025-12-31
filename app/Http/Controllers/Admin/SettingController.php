<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    // General Information
    public function generalInformationIndex()
    {
        $settings = $this->getSettingsByCategory('general-information');
        return view('backend.admin.settings.general-information.index', compact('settings'));
    }

    public function generalInformationUpdate(Request $request)
    {
        $this->validateSettings($request, 'general-information');
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'General Information settings updated successfully!');
    }

    // Branding & Media
    public function brandingMediaIndex()
    {
        $settings = $this->getSettingsByCategory('branding-media');
        return view('backend.admin.settings.branding-media.index', compact('settings'));
    }

    public function brandingMediaUpdate(Request $request)
    {
        $this->handleFileUploads($request);
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'Branding & Media settings updated successfully!');
    }

    // Contact Information
    public function contactInformationIndex()
    {
        $settings = $this->getSettingsByCategory('contact-information');
        return view('backend.admin.settings.contact-information.index', compact('settings'));
    }

    public function contactInformationUpdate(Request $request)
    {
        $this->validateSettings($request, 'contact-information');
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'Contact Information settings updated successfully!');
    }

    // SEO & Analytics
    public function seoAnalyticsIndex()
    {
        $settings = $this->getSettingsByCategory('seo-analytics');
        return view('backend.admin.settings.seo-analytics.index', compact('settings'));
    }

    public function seoAnalyticsUpdate(Request $request)
    {
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'SEO & Analytics settings updated successfully!');
    }

    // Email & SMTP
    public function emailSmtpIndex()
    {
        $settings = $this->getSettingsByCategory('email-smtp-notifications');
        return view('backend.admin.settings.email-smtp-notifications.index', compact('settings'));
    }

    public function emailSmtpUpdate(Request $request)
    {
        $this->validateSettings($request, 'email-smtp-notifications');
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'Email & SMTP settings updated successfully!');
    }

    // Payment Gateway
    public function paymentGatewayIndex()
    {
        $settings = $this->getSettingsByCategory('payment-gateway-settings');
        return view('backend.admin.settings.payment-gateway-settings.index', compact('settings'));
    }

    public function paymentGatewayUpdate(Request $request)
    {
        $this->validateSettings($request, 'payment-gateway-settings');
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'Payment Gateway settings updated successfully!');
    }

    // User Authentication
    public function userAuthIndex()
    {
        $settings = $this->getSettingsByCategory('user-authentication-settings');
        return view('backend.admin.settings.user-authentication-settings.index', compact('settings'));
    }

    public function userAuthUpdate(Request $request)
    {
        $this->validateSettings($request, 'user-authentication-settings');
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'User Authentication settings updated successfully!');
    }

    // Security & Privacy
    public function securityPrivacyIndex()
    {
        $settings = $this->getSettingsByCategory('security-privacy');
        return view('backend.admin.settings.security-privacy.index', compact('settings'));
    }

    public function securityPrivacyUpdate(Request $request)
    {
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'Security & Privacy settings updated successfully!');
    }

    // Localization & Regional
    public function localizationIndex()
    {
        $settings = $this->getSettingsByCategory('localization-regional-settings');
        return view('backend.admin.settings.localization-regional-settings.index', compact('settings'));
    }

    public function localizationUpdate(Request $request)
    {
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'Localization settings updated successfully!');
    }

    // Performance & Caching
    public function performanceIndex()
    {
        $settings = $this->getSettingsByCategory('performance-caching');
        return view('backend.admin.settings.performance-caching.index', compact('settings'));
    }

    public function performanceUpdate(Request $request)
    {
        $this->updateSettings($request);
        return redirect()->back()->with('success', 'Performance & Caching settings updated successfully!');
    }

    private function updateSettings(Request $request)
    {
        foreach ($request->except(['_token', '_method']) as $key => $value) {
            if (!$request->hasFile($key)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }
        Cache::forget('settings');
        Cache::forget('all_settings');
    }

    public function show($id)
    {
        return redirect()->route('admin.settings.index');
    }

    public function index()
    {
        return view('backend.admin.settings.index');
    }

    public function create()
    {
        return redirect()->route('admin.settings.index');
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.settings.index');
    }

    public function edit($id)
    {
        return redirect()->route('admin.settings.index');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.settings.index');
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('admin.settings.index');
    }
    
    private function validateSettings(Request $request, $category)
    {
        $rules = [];
        
        switch ($category) {
            case 'general-information':
                $rules = [
                    'site_name' => 'required|string|max:255',
                    'site_url' => 'required|url',
                    'default_language' => 'required|string|in:en,es,fr',
                    'timezone' => 'required|string',
                    'default_currency' => 'required|string|in:USD,EUR,GBP',
                ];
                break;
                
            case 'contact-information':
                $rules = [
                    'support_email' => 'required|email',
                    'admin_email' => 'required|email',
                    'contact_phone' => 'nullable|string|max:20',
                ];
                break;
                
            case 'email-smtp-notifications':
                $rules = [
                    'mail_host' => 'required|string',
                    'mail_port' => 'required|integer|min:1|max:65535',
                    'mail_from_address' => 'required|email',
                    'mail_from_name' => 'required|string|max:255',
                ];
                break;
                
            case 'payment-gateway-settings':
                $rules = [
                    'payment_currency' => 'required|string|in:USD,EUR,GBP',
                    'payment_gateway' => 'required|string|in:stripe,paypal',
                    'tax_rate' => 'nullable|numeric|min:0|max:100',
                ];
                break;
                
            case 'user-authentication-settings':
                $rules = [
                    'password_min_length' => 'required|integer|min:6|max:50',
                    'max_login_attempts' => 'required|integer|min:1|max:20',
                    'lockout_duration' => 'required|integer|min:1|max:1440',
                ];
                break;
        }
        
        if (!empty($rules)) {
            $request->validate($rules);
        }
    }
    
    private function handleFileUploads(Request $request)
    {
        $fileFields = ['logo_light', 'logo_dark', 'logo_mobile', 'favicon', 'app_icon', 'default_background_image', 'login_logo', 'login_background'];
        
        // Validate file uploads
        $fileRules = [];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $fileRules[$field] = 'image|mimes:jpeg,png,jpg,gif,svg,ico|max:2048';
            }
        }
        
        if (!empty($fileRules)) {
            $request->validate($fileRules);
        }
        
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = time() . '_' . $field . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('uploads/branding', $filename, 'public');
                
                // Delete old file if exists
                $oldPath = Setting::where('key', $field)->value('value');
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
                
                Setting::updateOrCreate(
                    ['key' => $field],
                    ['value' => $path]
                );
            }
        }
    }



    private function getSettingsByCategory($category)
    {
        $categoryMappings = [
            'general-information' => ['site_name', 'site_tagline', 'default_language', 'timezone', 'default_currency', 'site_url', 'default_user_role'],
            'branding-media' => ['logo_light', 'logo_dark', 'logo_mobile', 'favicon', 'app_icon', 'default_background_image', 'login_logo', 'login_background'],
            'contact-information' => ['support_email', 'admin_email', 'contact_phone', 'company_address', 'social_facebook', 'social_instagram', 'social_twitter', 'social_linkedin', 'social_youtube', 'social_tiktok', 'google_maps_api_key'],
            'seo-analytics' => ['meta_title', 'meta_description', 'meta_keywords', 'google_analytics_id', 'google_tag_manager_id', 'robots_txt_content', 'sitemap_url'],
            'email-smtp-notifications' => ['mail_driver', 'mail_host', 'mail_port', 'mail_username', 'mail_password', 'mail_encryption', 'mail_from_address', 'mail_from_name', 'email_notifications_enabled'],
            'payment-gateway-settings' => ['payment_currency', 'payment_gateway', 'stripe_public_key', 'stripe_secret_key', 'paypal_client_id', 'paypal_client_secret', 'tax_rate', 'invoice_prefix', 'payment_mode'],
            'user-authentication-settings' => ['password_min_length', 'password_require_numbers', 'password_require_special_chars', 'email_verification_required', 'mfa_enabled', 'max_login_attempts', 'lockout_duration', 'captcha_login', 'captcha_registration'],
            'security-privacy' => ['force_https', 'cors_enabled', 'csp_header', 'privacy_policy_url', 'terms_conditions_url', 'gdpr_consent_enabled', 'data_retention_period'],
            'localization-regional-settings' => ['supported_languages', 'date_format', 'time_format', 'number_format', 'currency_symbol', 'currency_placement'],
            'performance-caching' => ['cache_duration', 'query_cache_enabled', 'cdn_url', 'asset_versioning']
        ];

        $keys = $categoryMappings[$category] ?? [];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->toArray();
        
        // Add default values for missing keys
        foreach ($keys as $key) {
            if (!isset($settings[$key])) {
                $settings[$key] = '';
            }
        }
        
        return $settings;
    }
}