<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ResumeTemplate;

class ResumeTemplateSeeder extends Seeder
{
    public function run()
    {
        $paths = [
            'assets/images/1.webp',
            'assets/images/2.webp',
            'assets/images/3.webp',
            'assets/images/4.webp',
            'assets/images/5.webp',
            'assets/images/6.webp',
            'assets/images/7.webp',
            'assets/images/8.webp',
            'assets/images/9.webp',
        ];

        $templates = [
            [
                'name' => 'Modern',
                'slug' => 'modern',
                'description' => 'A clean and modern resume template',
                'is_active' => true,
                'is_premium' => false,
            ],
            [
                'name' => 'Classic',
                'slug' => 'classic',
                'description' => 'A traditional and professional resume template',
                'is_active' => true,
                'is_premium' => false,
            ],
            [
                'name' => 'Creative',
                'slug' => 'creative',
                'description' => 'A creative and colorful resume template',
                'is_active' => true,
                'is_premium' => true,
            ],
            [
                'name' => 'Elegant',
                'slug' => 'elegant',
                'description' => 'A stylish and elegant resume template',
                'is_active' => true,
                'is_premium' => true,
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'description' => 'A highly professional resume template',
                'is_active' => true,
                'is_premium' => false,
            ],
            [
                'name' => 'Minimalist',
                'slug' => 'minimalist',
                'description' => 'A simple and minimalist resume template',
                'is_active' => true,
                'is_premium' => false,
            ],
            [
                'name' => 'Bold',
                'slug' => 'bold',
                'description' => 'A bold and modern resume template',
                'is_active' => true,
                'is_premium' => true,
            ],
            [
                'name' => 'Creative Pro',
                'slug' => 'creative-pro',
                'description' => 'A professional creative resume template',
                'is_active' => true,
                'is_premium' => true,
            ],
            [
                'name' => 'Startup',
                'slug' => 'startup',
                'description' => 'A fresh template perfect for startup applications',
                'is_active' => true,
                'is_premium' => false,
            ]
        ];

        foreach ($templates as $index => $template) {
            $template['thumbnail'] = $paths[$index] ?? null;

            ResumeTemplate::updateOrCreate(
                ['slug' => $template['slug']],
                $template
            );
        }
    }
}
