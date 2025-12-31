<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LandingPageContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            [
                'section' => 'hero',
                'key' => 'title',
                'value' => 'Build Your Future with AI-Powered Career Tools',
                'type' => 'text'
            ],
            [
                'section' => 'hero',
                'key' => 'subtitle',
                'value' => 'Whether you\'re building your career, teaching others, or finding talent - our platform has everything you need to succeed in today\'s competitive market.',
                'type' => 'text'
            ],
            [
                'section' => 'features',
                'key' => 'title',
                'value' => 'Powerful Features for Everyone',
                'type' => 'text'
            ],
            [
                'section' => 'features',
                'key' => 'subtitle',
                'value' => 'Our comprehensive platform provides tools and resources for every stage of your career journey',
                'type' => 'text'
            ],
            [
                'section' => 'stats',
                'key' => 'active_users',
                'value' => '50000',
                'type' => 'number'
            ],
            [
                'section' => 'stats',
                'key' => 'resumes_created',
                'value' => '15000',
                'type' => 'number'
            ],
            [
                'section' => 'stats',
                'key' => 'jobs_posted',
                'value' => '5000',
                'type' => 'number'
            ],
            [
                'section' => 'stats',
                'key' => 'courses_available',
                'value' => '500',
                'type' => 'number'
            ],
            [
                'section' => 'testimonials',
                'key' => 'title',
                'value' => 'What Our Users Say',
                'type' => 'text'
            ],
            [
                'section' => 'testimonials',
                'key' => 'subtitle',
                'value' => 'Join thousands of satisfied users who have transformed their careers with our platform',
                'type' => 'text'
            ],
            [
                'section' => 'pricing',
                'key' => 'title',
                'value' => 'Choose Your Plan',
                'type' => 'text'
            ],
            [
                'section' => 'pricing',
                'key' => 'subtitle',
                'value' => 'Flexible pricing options for individuals and businesses',
                'type' => 'text'
            ],
            [
                'section' => 'cta',
                'key' => 'title',
                'value' => 'Ready to Transform Your Career?',
                'type' => 'text'
            ],
            [
                'section' => 'cta',
                'key' => 'subtitle',
                'value' => 'Join thousands of professionals who are already using our platform to achieve their career goals',
                'type' => 'text'
            ]
        ];

        foreach ($contents as $content) {
            DB::table('landing_page_contents')->updateOrInsert(
                ['section' => $content['section'], 'key' => $content['key']],
                [
                    'value' => $content['value'],
                    'type' => $content['type'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
    }
}