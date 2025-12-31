<?php
namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // 1. General Information
            ['key' => 'site_name', 'value' => 'Talent Hub'],
            ['key' => 'site_tagline', 'value' => 'Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI'],
            ['key' => 'default_language', 'value' => 'en'],
            ['key' => 'timezone', 'value' => 'Asia/Dhaka'],
            ['key' => 'default_currency', 'value' => 'USD'],
            ['key' => 'site_url', 'value' => 'https://talent-hub.wrappernetwork.com/'],
            ['key' => 'default_user_role', 'value' => 'customer'],

            // 2. Branding / Media
            ['key' => 'logo_light', 'value' => 'uploads/branding/light.png'],
            ['key' => 'logo_dark', 'value' => 'uploads/branding/dark.png'],
            ['key' => 'logo_mobile', 'value' => 'uploads/branding/mobile_logo.jpg'],
            ['key' => 'favicon', 'value' => 'uploads/branding/favicon.png'],
            ['key' => 'app_icon', 'value' => 'uploads/branding/app_icon.jpg'],
            ['key' => 'default_background_image', 'value' => 'uploads/branding/bg-default.jpg'],
            ['key' => 'login_logo', 'value' => 'uploads/branding/login-logo.jpg'],
            ['key' => 'login_background', 'value' => 'uploads/branding/login-bg.jpg'],

            // 3. Contact Information
            ['key' => 'support_email', 'value' => 'wrappernetwork@gmail.com'],
            ['key' => 'admin_email', 'value' => 'wrappernetwork@gmail.com'],
            ['key' => 'contact_phone', 'value' => '+880 1340-424625'],
            ['key' => 'company_address', 'value' => 'Mirpur DOHS, Dhaka-1216, Bangladesh'],
            ['key' => 'company_name', 'value' => 'Talent Hub'],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/wrappernetwork'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/wrappernetwork'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com/wrappernetwork'],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com/company/wrappernetwork'],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/@wrappernetwork'],
            ['key' => 'social_tiktok', 'value' => 'https://tiktok.com/@wrappernetwork'],
            ['key' => 'google_maps_api_key', 'value' => 'your_google_maps_api_key'],

            // 4. SEO & Analytics
            ['key' => 'meta_title', 'value' => 'Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI'],
            ['key' => 'meta_description', 'value' => 'Talent-Hub is your all-in-one platform to build smart resumes, land jobs, and upgrade your skills with AI. Join now for career success!'],
            ['key' => 'meta_keywords', 'value' => 'resume builder, AI resume, job search, career development, online courses, Talent Hub'],
            ['key' => 'google_analytics_id', 'value' => 'GA-XXXXXXXXX'],
            ['key' => 'google_tag_manager_id', 'value' => 'GTM-XXXXXXX'],
            ['key' => 'robots_txt_content', 'value' => "User-agent: *\nDisallow: /admin/\nSitemap: /sitemap.xml"],
            ['key' => 'sitemap_url', 'value' => '/sitemap.xml'],

            // 5. Email / SMTP / Notifications
            ['key' => 'mail_driver', 'value' => 'smtp'],
            ['key' => 'mail_host', 'value' => 'smtp.gmail.com'],
            ['key' => 'mail_port', 'value' => '587'],
            ['key' => 'mail_username', 'value' => 'your_email@gmail.com'],
            ['key' => 'mail_password', 'value' => 'your_app_password'],
            ['key' => 'mail_encryption', 'value' => 'tls'],
            ['key' => 'mail_from_address', 'value' => 'noreply@wrappernetwork.com'],
            ['key' => 'mail_from_name', 'value' => 'AI Resume Builder'],
            ['key' => 'email_notifications_enabled', 'value' => '1'],

            // 6. Payment / Gateway Settings
            ['key' => 'payment_currency', 'value' => 'USD'],
            ['key' => 'payment_gateway', 'value' => 'stripe'],
            ['key' => 'stripe_public_key', 'value' => 'pk_test_example'],
            ['key' => 'stripe_secret_key', 'value' => 'sk_test_example'],
            ['key' => 'paypal_client_id', 'value' => 'your_paypal_client_id'],
            ['key' => 'paypal_client_secret', 'value' => 'your_paypal_client_secret'],
            ['key' => 'tax_rate', 'value' => '8.5'],
            ['key' => 'invoice_prefix', 'value' => 'INV-'],
            ['key' => 'payment_mode', 'value' => 'sandbox'],

            // 7. User & Authentication Settings
            ['key' => 'password_min_length', 'value' => '8'],
            ['key' => 'password_require_numbers', 'value' => '1'],
            ['key' => 'password_require_special_chars', 'value' => '1'],
            ['key' => 'email_verification_required', 'value' => '1'],
            ['key' => 'mfa_enabled', 'value' => '0'],
            ['key' => 'max_login_attempts', 'value' => '5'],
            ['key' => 'lockout_duration', 'value' => '15'],
            ['key' => 'captcha_login', 'value' => '0'],
            ['key' => 'captcha_registration', 'value' => '1'],

            // 8. Security & Privacy
            ['key' => 'force_https', 'value' => '1'],
            ['key' => 'cors_enabled', 'value' => '1'],
            ['key' => 'csp_header', 'value' => "default-src 'self'"],
            ['key' => 'privacy_policy_url', 'value' => '/privacy-policy'],
            ['key' => 'terms_conditions_url', 'value' => '/terms-conditions'],
            ['key' => 'gdpr_consent_enabled', 'value' => '1'],
            ['key' => 'data_retention_period', 'value' => '365'],

            // 9. Localization / Regional Settings
            ['key' => 'supported_languages', 'value' => 'en,es,fr,de,it'],
            ['key' => 'date_format', 'value' => 'Y-m-d'],
            ['key' => 'time_format', 'value' => '24h'],
            ['key' => 'number_format', 'value' => 'en_US'],
            ['key' => 'currency_symbol', 'value' => '$'],
            ['key' => 'currency_placement', 'value' => 'before'],

            // 10. Performance & Caching
            ['key' => 'cache_duration', 'value' => '3600'],
            ['key' => 'query_cache_enabled', 'value' => '1'],
            ['key' => 'cdn_url', 'value' => 'https://cdn.wrappernetwork.com'],
            ['key' => 'asset_versioning', 'value' => '1'],

            // 11. Advanced Features & Integrations
            ['key' => 'google_api_key', 'value' => 'your_google_api_key'],
            ['key' => 'aws_access_key_id', 'value' => 'your_aws_access_key'],
            ['key' => 'aws_secret_access_key', 'value' => 'your_aws_secret_key'],
            ['key' => 'aws_default_region', 'value' => 'us-east-1'],
            ['key' => 'aws_bucket', 'value' => 'wrappernetwork-storage'],
            ['key' => 'twilio_sid', 'value' => 'your_twilio_sid'],
            ['key' => 'twilio_token', 'value' => 'your_twilio_token'],
            ['key' => 'webhook_url', 'value' => 'https://wrappernetwork.com/webhooks'],
            ['key' => 'maintenance_mode', 'value' => '0'],
            ['key' => 'debug_mode', 'value' => '0'],
            ['key' => 'custom_header_scripts', 'value' => ''],
            ['key' => 'custom_footer_scripts', 'value' => ''],

            // Additional Platform-Specific Settings
            ['key' => 'ai_api_key', 'value' => 'your_ai_api_key_here'],
            ['key' => 'commission_rate', 'value' => '15'],
            ['key' => 'instructor_payout_threshold', 'value' => '100'],
            ['key' => 'job_posting_fee', 'value' => '99'],
            ['key' => 'featured_job_fee', 'value' => '199'],
            ['key' => 'course_approval_required', 'value' => '1'],
            ['key' => 'max_resumes_per_user', 'value' => '10'],
            ['key' => 'free_trial_days', 'value' => '7'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}
