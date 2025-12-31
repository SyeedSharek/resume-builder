<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AiTool;

class AiToolsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tools = [
            [
                'name' => 'AI Article Generator',
                'slug' => 'ai-article-generator',
                'description' => 'Generate unique and engaging articles with AI.',
                'category' => 'text',
                'provider' => 'openai',
                'settings' => json_encode(['model' => 'gpt-3.5-turbo']),
                'role_access' => json_encode(['admin', 'customer']),
                'is_active' => true,
                'request_limit' => 1000,
                'cost_per_request' => 0.01,
            ],
            [
                'name' => 'AI Image Generator',
                'slug' => 'ai-image-generator',
                'description' => 'Create stunning images from text prompts.',
                'category' => 'image',
                'provider' => 'openai',
                'settings' => json_encode(['model' => 'dall-e-2']),
                'role_access' => json_encode(['admin', 'customer']),
                'is_active' => true,
                'request_limit' => 500,
                'cost_per_request' => 0.05,
            ],
            [
                'name' => 'AI Code Generator',
                'slug' => 'ai-code-generator',
                'description' => 'Generate code snippets for various programming languages.',
                'category' => 'text',
                'provider' => 'openai',
                'settings' => json_encode(['model' => 'code-davinci-002']),
                'role_access' => json_encode(['admin']),
                'is_active' => true,
                'request_limit' => 200,
                'cost_per_request' => 0.10,
            ],
            [
                'name' => 'AI Voice Generator',
                'slug' => 'ai-voice-generator',
                'description' => 'Generate realistic voiceovers from text.',
                'category' => 'audio',
                'provider' => 'google',
                'settings' => json_encode(['model' => 'text-to-speech']),
                'role_access' => json_encode(['admin', 'customer']),
                'is_active' => false,
                'request_limit' => 0,
                'cost_per_request' => 0.02,
            ],
            [
                'name' => 'AI Video Generator',
                'slug' => 'ai-video-generator',
                'description' => 'Create engaging videos from text and images.',
                'category' => 'video',
                'provider' => 'google',
                'settings' => json_encode(['model' => 'text-to-video']),
                'role_access' => json_encode(['admin']),
                'is_active' => false,
                'request_limit' => 0,
                'cost_per_request' => 0.20,
            ],
        ];

        foreach ($tools as $tool) {
            AiTool::create($tool);
        }
    }
}