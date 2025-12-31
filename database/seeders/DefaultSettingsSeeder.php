<?php
namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class DefaultSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaultSettings = [
            // General Information
            'site_name'                      => 'Talent Hub',
            'site_tagline'                   => 'Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI',
            'default_language'               => 'en',
            'timezone'                       => 'Asia/Dhaka',
            'default_currency'               => 'USD',
            'site_url'                       => 'https://talent-hub.wrappernetwork.com/',
            'default_user_role'              => 'customer',

            // Branding & Media
            'logo_light'                     => '',
            'logo_dark'                      => '',
            'logo_mobile'                    => '',
            'favicon'                        => '',
            'app_icon'                       => '',
            'default_background_image'       => '',
            'login_logo'                     => '',
            'login_background'               => '',

            // Contact Information
            'support_email'                  => 'wrappernetwork@gmail.com',
            'admin_email'                    => 'wrappernetwork@gmail.com',
            'contact_phone'                  => '+880 1340-424625',
            'company_address'                => 'Mirpur DOHS, Dhaka-1216, Bangladesh',
            'company_name'                   => 'Talent Hub',
            'social_facebook'                => '',
            'social_instagram'               => '',
            'social_twitter'                 => '',
            'social_linkedin'                => '',
            'social_youtube'                 => '',
            'social_tiktok'                  => '',
            'google_maps_api_key'            => '',

            // SEO & Analytics
            'meta_title'                     => 'Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI',
            'meta_description'               => 'Talent-Hub is your all-in-one platform to build smart resumes, land jobs, and upgrade your skills with AI. Join now for career success!',
            'meta_keywords'                  => 'resume builder, AI resume, job search, career development, online courses, Talent Hub',
            'google_analytics_id'            => '',
            'google_tag_manager_id'          => '',
            'robots_txt_content'             => "User-agent: *\nDisallow: /admin/\nDisallow: /api/",
            'sitemap_url'                    => '/sitemap.xml',

            // Email & SMTP
            'mail_driver'                    => 'smtp',
            'mail_host'                      => 'smtp.gmail.com',
            'mail_port'                      => '587',
            'mail_username'                  => '',
            'mail_password'                  => '',
            'mail_encryption'                => 'tls',
            'mail_from_address'              => 'noreply@talent-hub.com',
            'mail_from_name'                 => 'Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI',
            'email_notifications_enabled'    => '1',

            // Payment Gateway
            'payment_currency'               => 'USD',
            'payment_gateway'                => 'stripe',
            'stripe_public_key'              => '',
            'stripe_secret_key'              => '',
            'paypal_client_id'               => '',
            'paypal_client_secret'           => '',
            'tax_rate'                       => '0.00',
            'invoice_prefix'                 => 'INV-',
            'payment_mode'                   => 'sandbox',

            // User & Authentication
            'password_min_length'            => '8',
            'password_require_numbers'       => '1',
            'password_require_special_chars' => '1',
            'email_verification_required'    => '1',
            'mfa_enabled'                    => '0',
            'max_login_attempts'             => '5',
            'lockout_duration'               => '15',
            'captcha_login'                  => '0',
            'captcha_registration'           => '0',

            // Security & Privacy
            'force_https'                    => '1',
            'cors_enabled'                   => '0',
            'csp_header'                     => '',
            'privacy_policy_url'             => '/privacy-policy',
            'terms_conditions_url'           => '/terms-conditions',
            'gdpr_consent_enabled'           => '1',
            'data_retention_period'          => '365',

            // Localization & Regional
            'supported_languages'            => 'en,es,fr',
            'date_format'                    => 'Y-m-d',
            'time_format'                    => 'H:i:s',
            'number_format'                  => 'en_US',
            'currency_symbol'                => '$',
            'currency_placement'             => 'before',

            // Performance & Caching
            'cache_duration'                 => '3600',
            'query_cache_enabled'            => '1',
            'cdn_url'                        => '',
            'asset_versioning'               => '1',
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
