<?php

namespace Database\Seeders;

use App\Models\AiTool;
use Illuminate\Database\Seeder;

class AiToolSeeder extends Seeder
{
    public function run(): void
    {
        $tools = [
            // Text Generation Tools
            [
                'name' => 'Resume Content Generator',
                'slug' => 'resume-content-generator',
                'description' => 'Generate compelling resume content with ATS optimization and industry-specific keywords',
                'category' => 'text',
                'provider' => 'openai',
                'is_active' => true,
                'request_limit' => 1000,
                'cost_per_request' => 0.0150,
                'role_access' => ['customer', 'instructor'],
                'settings' => ['model' => 'gpt-4o-mini', 'max_tokens' => 2048, 'temperature' => 0.7]
            ],
            [
                'name' => 'Cover Letter Writer',
                'slug' => 'cover-letter-writer',
                'description' => 'Create personalized cover letters tailored to specific job descriptions and companies',
                'category' => 'text',
                'provider' => 'openai',
                'is_active' => true,
                'request_limit' => 500,
                'cost_per_request' => 0.0100,
                'role_access' => ['customer'],
                'settings' => ['model' => 'gpt-4o-mini', 'max_tokens' => 1500, 'temperature' => 0.8]
            ],
            [
                'name' => 'LinkedIn Profile Optimizer',
                'slug' => 'linkedin-profile-optimizer',
                'description' => 'Optimize LinkedIn profiles for better visibility and professional networking',
                'category' => 'text',
                'provider' => 'anthropic',
                'is_active' => true,
                'request_limit' => 300,
                'cost_per_request' => 0.0200,
                'role_access' => ['customer', 'instructor'],
                'settings' => ['model' => 'claude-3-haiku', 'max_tokens' => 2000, 'temperature' => 0.6]
            ],
            [
                'name' => 'Job Description Analyzer',
                'slug' => 'job-description-analyzer',
                'description' => 'Analyze job descriptions to extract key requirements and suggest resume improvements',
                'category' => 'text',
                'provider' => 'openai',
                'is_active' => true,
                'request_limit' => 800,
                'cost_per_request' => 0.0080,
                'role_access' => ['customer', 'vendor'],
                'settings' => ['model' => 'gpt-4o-mini', 'max_tokens' => 1200, 'temperature' => 0.3]
            ],
            [
                'name' => 'Interview Question Generator',
                'slug' => 'interview-question-generator',
                'description' => 'Generate relevant interview questions based on job roles and skill requirements',
                'category' => 'text',
                'provider' => 'anthropic',
                'is_active' => true,
                'request_limit' => 400,
                'cost_per_request' => 0.0120,
                'role_access' => ['instructor', 'vendor'],
                'settings' => ['model' => 'claude-3-haiku', 'max_tokens' => 1800, 'temperature' => 0.7]
            ],
            [
                'name' => 'Skills Assessment Creator',
                'slug' => 'skills-assessment-creator',
                'description' => 'Create comprehensive skills assessments and quizzes for various job roles',
                'category' => 'text',
                'provider' => 'openai',
                'is_active' => true,
                'request_limit' => 200,
                'cost_per_request' => 0.0250,
                'role_access' => ['instructor'],
                'settings' => ['model' => 'gpt-4o', 'max_tokens' => 3000, 'temperature' => 0.5]
            ],
            
            // Image Generation Tools
            [
                'name' => 'Professional Headshot Generator',
                'slug' => 'professional-headshot-generator',
                'description' => 'Generate professional headshots for resumes and LinkedIn profiles',
                'category' => 'image',
                'provider' => 'stability',
                'is_active' => true,
                'request_limit' => 50,
                'cost_per_request' => 0.2000,
                'role_access' => ['customer'],
                'settings' => ['model' => 'stable-diffusion-xl', 'size' => '1024x1024', 'steps' => 30]
            ],
            [
                'name' => 'Resume Infographic Creator',
                'slug' => 'resume-infographic-creator',
                'description' => 'Create visual infographic resumes with charts and professional layouts',
                'category' => 'image',
                'provider' => 'midjourney',
                'is_active' => true,
                'request_limit' => 25,
                'cost_per_request' => 0.3500,
                'role_access' => ['customer'],
                'settings' => ['version' => '6.0', 'quality' => 'high', 'aspect_ratio' => '3:4']
            ],
            [
                'name' => 'Company Logo Generator',
                'slug' => 'company-logo-generator',
                'description' => 'Generate professional logos for startups and small businesses',
                'category' => 'image',
                'provider' => 'dalle',
                'is_active' => false,
                'request_limit' => 30,
                'cost_per_request' => 0.1500,
                'role_access' => ['vendor'],
                'settings' => ['model' => 'dall-e-3', 'size' => '1024x1024', 'quality' => 'hd']
            ],
            
            // Audio Processing Tools
            [
                'name' => 'Interview Audio Transcriber',
                'slug' => 'interview-audio-transcriber',
                'description' => 'Transcribe interview recordings with speaker identification and timestamps',
                'category' => 'audio',
                'provider' => 'openai',
                'is_active' => true,
                'request_limit' => 100,
                'cost_per_request' => 0.0060,
                'role_access' => ['instructor', 'vendor'],
                'settings' => ['model' => 'whisper-1', 'language' => 'auto', 'response_format' => 'verbose_json']
            ],
            [
                'name' => 'Pronunciation Coach',
                'slug' => 'pronunciation-coach',
                'description' => 'Analyze pronunciation and provide feedback for interview preparation',
                'category' => 'audio',
                'provider' => 'elevenlabs',
                'is_active' => true,
                'request_limit' => 75,
                'cost_per_request' => 0.0400,
                'role_access' => ['customer', 'instructor'],
                'settings' => ['voice_id' => 'professional', 'stability' => 0.75, 'similarity_boost' => 0.75]
            ],
            
            // Video Processing Tools
            [
                'name' => 'Video Resume Creator',
                'slug' => 'video-resume-creator',
                'description' => 'Create professional video resumes with AI-generated avatars and voiceovers',
                'category' => 'video',
                'provider' => 'synthesia',
                'is_active' => false,
                'request_limit' => 10,
                'cost_per_request' => 2.5000,
                'role_access' => ['customer'],
                'settings' => ['avatar' => 'professional', 'background' => 'office', 'duration_limit' => 120]
            ],
            [
                'name' => 'Interview Simulation',
                'slug' => 'interview-simulation',
                'description' => 'Create realistic interview simulations with AI interviewers',
                'category' => 'video',
                'provider' => 'heygen',
                'is_active' => true,
                'request_limit' => 20,
                'cost_per_request' => 1.8000,
                'role_access' => ['customer', 'instructor'],
                'settings' => ['interviewer_type' => 'professional', 'session_length' => 30, 'feedback_enabled' => true]
            ]
        ];

        foreach ($tools as $tool) {
            AiTool::updateOrCreate(
                ['slug' => $tool['slug']],
                $tool
            );
        }
    }
}