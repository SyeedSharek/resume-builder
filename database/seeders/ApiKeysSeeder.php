<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApiKey;

class ApiKeysSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $keys = [
            [
                'name' => 'OpenAI API Key',
                'provider' => 'openai',
                'service_type' => 'ai',
                'api_key' => 'sk-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
                'secret_key' => null,
                'config' => json_encode(['model' => 'gpt-3.5-turbo']),
                'is_active' => true,
                'rate_limit' => 1000,
                'region' => null,
                'is_fallback' => false,
            ],
            [
                'name' => 'Google Cloud API Key',
                'provider' => 'google',
                'service_type' => 'ai',
                'api_key' => 'AIzaSyxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
                'secret_key' => null,
                'config' => json_encode(['model' => 'text-to-speech']),
                'is_active' => true,
                'rate_limit' => 500,
                'region' => 'us-central1',
                'is_fallback' => false,
            ],
            [
                'name' => 'Stripe API Key',
                'provider' => 'stripe',
                'service_type' => 'payment',
                'api_key' => 'sk_test_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
                'secret_key' => 'whsec_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
                'config' => null,
                'is_active' => true,
                'rate_limit' => 100,
                'region' => null,
                'is_fallback' => false,
            ],
        ];

        foreach ($keys as $key) {
            ApiKey::create($key);
        }
    }
}