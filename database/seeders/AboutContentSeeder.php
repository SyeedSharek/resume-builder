<?php

namespace Database\Seeders;

use App\Models\AboutContent;
use Illuminate\Database\Seeder;

class AboutContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            // Hero Section
            ['section' => 'hero', 'key' => 'title', 'value' => 'AI-Powered Career Development Platform', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'hero', 'key' => 'description', 'value' => 'Transform your career with our comprehensive AI-driven platform combining resume building, job marketplace, and learning management.', 'type' => 'textarea', 'sort_order' => 2],
            ['section' => 'hero', 'key' => 'badge_1', 'value' => 'Industry Leader', 'type' => 'text', 'sort_order' => 3],
            ['section' => 'hero', 'key' => 'badge_2', 'value' => '50,000+ Active Users', 'type' => 'text', 'sort_order' => 4],
            ['section' => 'hero', 'key' => 'badge_3', 'value' => 'Global Platform', 'type' => 'text', 'sort_order' => 5],

            // Company Section
            ['section' => 'company', 'key' => 'title', 'value' => 'About Our Company', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'company', 'key' => 'description', 'value' => 'We are revolutionizing career development through artificial intelligence, helping professionals worldwide achieve their career goals with cutting-edge technology and personalized guidance.', 'type' => 'textarea', 'sort_order' => 2],
            ['section' => 'company', 'key' => 'image', 'value' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?q=80&w=2070&auto=format&fit=crop', 'type' => 'url', 'sort_order' => 3],

            // Statistics
            ['section' => 'stats', 'key' => 'resumes', 'value' => '100K+', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'stats', 'key' => 'resumes_label', 'value' => 'Resumes Created', 'type' => 'text', 'sort_order' => 2],
            ['section' => 'stats', 'key' => 'jobs', 'value' => '25K+', 'type' => 'text', 'sort_order' => 3],
            ['section' => 'stats', 'key' => 'jobs_label', 'value' => 'Jobs Posted', 'type' => 'text', 'sort_order' => 4],
            ['section' => 'stats', 'key' => 'courses', 'value' => '500+', 'type' => 'text', 'sort_order' => 5],
            ['section' => 'stats', 'key' => 'courses_label', 'value' => 'Courses Available', 'type' => 'text', 'sort_order' => 6],
            ['section' => 'stats', 'key' => 'satisfaction', 'value' => '98%', 'type' => 'text', 'sort_order' => 7],
            ['section' => 'stats', 'key' => 'satisfaction_label', 'value' => 'User Satisfaction', 'type' => 'text', 'sort_order' => 8],

            // Mission Vision Values
            ['section' => 'mission', 'key' => 'title', 'value' => 'Our Mission', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'mission', 'key' => 'description', 'value' => 'To democratize career success by providing AI-powered tools that help professionals create compelling resumes, discover perfect job matches, and continuously develop their skills through personalized learning paths.', 'type' => 'textarea', 'sort_order' => 2],
            
            ['section' => 'vision', 'key' => 'title', 'value' => 'Our Vision', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'vision', 'key' => 'description', 'value' => 'To become the global standard for AI-driven career development, where every professional has access to intelligent tools that accelerate their career growth and every employer finds the perfect talent match.', 'type' => 'textarea', 'sort_order' => 2],
            
            ['section' => 'values', 'key' => 'title', 'value' => 'Our Values', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'values', 'key' => 'description', 'value' => 'Excellence in AI innovation, transparency in our processes, inclusivity in our platform design, and unwavering commitment to user privacy and data security.', 'type' => 'textarea', 'sort_order' => 2],

            // CTA Section
            ['section' => 'cta', 'key' => 'title', 'value' => 'Join 50,000+ Professionals Advancing Their Careers', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'cta', 'key' => 'description', 'value' => 'Start your journey today with our comprehensive AI-powered career development platform. No credit card required for your free trial.', 'type' => 'textarea', 'sort_order' => 2],
        ];

        foreach ($contents as $content) {
            AboutContent::create($content);
        }
    }
}