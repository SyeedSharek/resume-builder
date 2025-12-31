<?php

namespace Database\Seeders;

use App\Models\ApiKey;
use Illuminate\Database\Seeder;

class ApiKeySeeder extends Seeder
{
    public function run(): void
    {
        $keys = [
            // AI Service Providers
            [
                'name' => 'OpenAI Production API',
                'provider' => 'openai',
                'service_type' => 'ai',
                'api_key' => 'sk-proj-' . str_repeat('x', 48),
                'is_active' => true,
                'rate_limit' => 10000,
                'region' => 'us-east-1',
                'is_fallback' => false,
                'config' => [
                    'organization' => 'org-' . str_repeat('x', 24),
                    'project' => 'proj-' . str_repeat('x', 24),
                    'models' => ['gpt-4o', 'gpt-4o-mini', 'gpt-3.5-turbo'],
                    'max_tokens' => 4096,
                    'timeout' => 30
                ]
            ],
            [
                'name' => 'OpenAI Backup API',
                'provider' => 'openai',
                'service_type' => 'ai',
                'api_key' => 'sk-proj-' . str_repeat('y', 48),
                'is_active' => true,
                'rate_limit' => 5000,
                'region' => 'us-west-2',
                'is_fallback' => true,
                'config' => [
                    'organization' => 'org-' . str_repeat('y', 24),
                    'project' => 'proj-' . str_repeat('y', 24),
                    'models' => ['gpt-4o-mini', 'gpt-3.5-turbo'],
                    'max_tokens' => 2048,
                    'timeout' => 20
                ]
            ],
            [
                'name' => 'Anthropic Claude API',
                'provider' => 'anthropic',
                'service_type' => 'ai',
                'api_key' => 'sk-ant-api03-' . str_repeat('x', 40) . '-' . str_repeat('x', 40) . 'AA',
                'is_active' => true,
                'rate_limit' => 8000,
                'region' => 'us-west-2',
                'is_fallback' => true,
                'config' => [
                    'version' => '2023-06-01',
                    'models' => ['claude-3-5-sonnet-20241022', 'claude-3-haiku-20240307'],
                    'max_tokens' => 4096,
                    'timeout' => 45
                ]
            ],
            [
                'name' => 'Google Gemini API',
                'provider' => 'google',
                'service_type' => 'ai',
                'api_key' => 'AIza' . str_repeat('x', 35),
                'is_active' => false,
                'rate_limit' => 6000,
                'region' => 'us-central1',
                'is_fallback' => true,
                'config' => [
                    'models' => ['gemini-1.5-pro', 'gemini-1.5-flash'],
                    'safety_settings' => 'medium',
                    'timeout' => 30
                ]
            ],
            
            // Image Generation Services
            [
                'name' => 'Stability AI SDXL',
                'provider' => 'stability',
                'service_type' => 'ai',
                'api_key' => 'sk-' . str_repeat('x', 40),
                'is_active' => true,
                'rate_limit' => 500,
                'config' => [
                    'models' => ['stable-diffusion-xl-1024-v1-0'],
                    'default_steps' => 30,
                    'default_cfg_scale' => 7,
                    'timeout' => 60
                ]
            ],
            [
                'name' => 'DALL-E 3 API',
                'provider' => 'openai',
                'service_type' => 'ai',
                'api_key' => 'sk-proj-' . str_repeat('z', 48),
                'is_active' => true,
                'rate_limit' => 200,
                'config' => [
                    'model' => 'dall-e-3',
                    'sizes' => ['1024x1024', '1792x1024', '1024x1792'],
                    'quality' => 'hd',
                    'timeout' => 120
                ]
            ],
            
            // Audio Services
            [
                'name' => 'ElevenLabs Voice API',
                'provider' => 'elevenlabs',
                'service_type' => 'ai',
                'api_key' => str_repeat('x', 32),
                'is_active' => true,
                'rate_limit' => 1000,
                'config' => [
                    'voices' => ['professional_male', 'professional_female'],
                    'model' => 'eleven_multilingual_v2',
                    'timeout' => 30
                ]
            ],
            
            // Payment Processing
            [
                'name' => 'Stripe Live Payment Gateway',
                'provider' => 'stripe',
                'service_type' => 'payment',
                'api_key' => 'pk_live_' . str_repeat('x', 24),
                'secret_key' => 'sk_live_' . str_repeat('x', 24),
                'is_active' => true,
                'rate_limit' => 1000,
                'config' => [
                    'webhook_secret' => 'whsec_' . str_repeat('x', 32),
                    'supported_currencies' => ['usd', 'eur', 'gbp'],
                    'capture_method' => 'automatic'
                ]
            ],
            [
                'name' => 'PayPal Payment Gateway',
                'provider' => 'paypal',
                'service_type' => 'payment',
                'api_key' => 'AX' . str_repeat('x', 78),
                'secret_key' => 'EX' . str_repeat('x', 78),
                'is_active' => false,
                'rate_limit' => 500,
                'config' => [
                    'mode' => 'live',
                    'webhook_id' => 'WH-' . str_repeat('x', 17),
                    'supported_currencies' => ['usd', 'eur']
                ]
            ],
            
            // Cloud Storage
            [
                'name' => 'AWS S3 Production Storage',
                'provider' => 'aws',
                'service_type' => 'storage',
                'api_key' => 'AKIA' . strtoupper(str_repeat('x', 16)),
                'secret_key' => str_repeat('x', 40),
                'is_active' => true,
                'region' => 'us-east-1',
                'config' => [
                    'bucket' => 'ai-cv-maker-prod-storage',
                    'cdn_url' => 'https://cdn.airesume.com',
                    'max_file_size' => '50MB',
                    'allowed_types' => ['pdf', 'doc', 'docx', 'jpg', 'png']
                ]
            ],
            [
                'name' => 'Google Cloud Storage',
                'provider' => 'google',
                'service_type' => 'storage',
                'api_key' => json_encode(['type' => 'service_account', 'project_id' => 'ai-cv-maker-prod']),
                'is_active' => false,
                'region' => 'us-central1',
                'config' => [
                    'bucket' => 'ai-cv-maker-gcs-backup',
                    'project_id' => 'ai-cv-maker-prod',
                    'timeout' => 30
                ]
            ],
            
            // Communication Services
            [
                'name' => 'Twilio SMS Service',
                'provider' => 'twilio',
                'service_type' => 'communication',
                'api_key' => 'AC' . str_repeat('x', 32),
                'secret_key' => str_repeat('x', 32),
                'is_active' => true,
                'rate_limit' => 1000,
                'config' => [
                    'phone_number' => '+1234567890',
                    'messaging_service_sid' => 'MG' . str_repeat('x', 32),
                    'supported_countries' => ['US', 'CA', 'GB', 'AU']
                ]
            ],
            [
                'name' => 'SendGrid Email Service',
                'provider' => 'sendgrid',
                'service_type' => 'communication',
                'api_key' => 'SG.' . str_repeat('x', 22) . '.' . str_repeat('x', 43),
                'is_active' => true,
                'rate_limit' => 10000,
                'config' => [
                    'from_email' => 'noreply@airesume.com',
                    'from_name' => 'AI Resume Builder',
                    'templates' => ['welcome', 'password_reset', 'subscription']
                ]
            ],
            [
                'name' => 'Slack Notifications',
                'provider' => 'slack',
                'service_type' => 'communication',
                'api_key' => 'xoxb-' . str_repeat('x', 51),
                'is_active' => false,
                'rate_limit' => 100,
                'config' => [
                    'channel' => '#alerts',
                    'username' => 'AI Resume Bot',
                    'webhook_url' => 'https://hooks.slack.com/services/xxx/xxx/xxx'
                ]
            ]
        ];

        foreach ($keys as $key) {
            ApiKey::updateOrCreate(
                ['name' => $key['name']],
                $key
            );
        }
    }
}