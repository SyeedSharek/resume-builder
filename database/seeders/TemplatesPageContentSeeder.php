<?php

namespace Database\Seeders;

use App\Models\TemplatesPageContent;
use Illuminate\Database\Seeder;

class TemplatesPageContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            // Hero Section
            ['section' => 'hero', 'key' => 'title', 'value' => 'Professional Resume Templates', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'hero', 'key' => 'description', 'value' => 'Choose from professionally designed templates to create your perfect CV. Stand out from the crowd with our ATS-friendly designs.', 'type' => 'textarea', 'sort_order' => 2],
            ['section' => 'hero', 'key' => 'badge_1', 'value' => 'ATS Friendly', 'type' => 'text', 'sort_order' => 3],
            ['section' => 'hero', 'key' => 'badge_2', 'value' => 'Easy Download', 'type' => 'text', 'sort_order' => 4],
            ['section' => 'hero', 'key' => 'badge_3', 'value' => 'Fully Customizable', 'type' => 'text', 'sort_order' => 5],
            ['section' => 'hero', 'key' => 'badge_4', 'value' => 'Mobile Responsive', 'type' => 'text', 'sort_order' => 6],

            // Premium CTA Section
            ['section' => 'premium_cta', 'key' => 'title', 'value' => 'Unlock Premium Templates', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'premium_cta', 'key' => 'description', 'value' => 'Join thousands of professionals and get instant access to our exclusive, ATS-optimized premium templates designed by industry experts.', 'type' => 'textarea', 'sort_order' => 2],
            ['section' => 'premium_cta', 'key' => 'benefit_1', 'value' => 'Access to all premium templates', 'type' => 'text', 'sort_order' => 3],
            ['section' => 'premium_cta', 'key' => 'benefit_2', 'value' => 'ATS-optimized designs', 'type' => 'text', 'sort_order' => 4],
            ['section' => 'premium_cta', 'key' => 'benefit_3', 'value' => 'Professional layouts', 'type' => 'text', 'sort_order' => 5],
            ['section' => 'premium_cta', 'key' => 'benefit_4', 'value' => 'Regular template updates', 'type' => 'text', 'sort_order' => 6],

            // Statistics Section
            ['section' => 'stats', 'key' => 'resumes_created', 'value' => '50K+', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'stats', 'key' => 'resumes_created_label', 'value' => 'Resumes Created', 'type' => 'text', 'sort_order' => 2],
            ['section' => 'stats', 'key' => 'success_rate', 'value' => '95%', 'type' => 'text', 'sort_order' => 3],
            ['section' => 'stats', 'key' => 'success_rate_label', 'value' => 'Interview Success Rate', 'type' => 'text', 'sort_order' => 4],
            ['section' => 'stats', 'key' => 'ats_compatible', 'value' => '100%', 'type' => 'text', 'sort_order' => 5],
            ['section' => 'stats', 'key' => 'ats_compatible_label', 'value' => 'ATS Compatible', 'type' => 'text', 'sort_order' => 6],

            // Final CTA Section
            ['section' => 'final_cta', 'key' => 'title', 'value' => 'Ready to Build Your Professional Resume?', 'type' => 'text', 'sort_order' => 1],
            ['section' => 'final_cta', 'key' => 'description', 'value' => 'Join over 50,000 professionals who have successfully landed their dream jobs using our AI-powered resume builder and professional templates.', 'type' => 'textarea', 'sort_order' => 2],
            ['section' => 'final_cta', 'key' => 'trust_1', 'value' => 'No Credit Card Required', 'type' => 'text', 'sort_order' => 3],
            ['section' => 'final_cta', 'key' => 'trust_2', 'value' => 'Ready in 5 Minutes', 'type' => 'text', 'sort_order' => 4],
            ['section' => 'final_cta', 'key' => 'trust_3', 'value' => 'Instant PDF Download', 'type' => 'text', 'sort_order' => 5],
        ];

        foreach ($contents as $content) {
            TemplatesPageContent::create($content);
        }
    }
}