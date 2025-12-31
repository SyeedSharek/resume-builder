<?php
namespace Database\Seeders;

use App\Models\HelpArticle;
use Illuminate\Database\Seeder;

class HelpArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            // FAQs
            [
                'type'     => 'faq',
                'title'    => 'How do I post a new job?',
                'content'  => 'Click on Quick Actions > Post New Job to create a job posting. Fill in the required details and publish.',
                'category' => 'jobs',
                'order'    => 1,
            ],
            [
                'type'     => 'faq',
                'title'    => 'How can I schedule interviews?',
                'content'  => 'Go to Applications, select a candidate, and click Schedule Interview. Choose date, time, and location.',
                'category' => 'interviews',
                'order'    => 2,
            ],
            [
                'type'     => 'faq',
                'title'    => 'How do I manage my team?',
                'content'  => 'Navigate to Team Management to add, edit, or remove team members. Set roles and permissions.',
                'category' => 'team',
                'order'    => 3,
            ],

            // Tutorials
            [
                'type'     => 'tutorial',
                'title'    => 'Getting Started Guide',
                'content'  => 'Learn the basics of using TalentHub Pro for recruiting.',
                'category' => 'basics',
                'order'    => 1,
                'metadata' => ['duration' => '5 min', 'url' => '#'],
            ],
            [
                'type'     => 'tutorial',
                'title'    => 'Advanced Search Features',
                'content'  => 'Master the advanced search and filtering capabilities.',
                'category' => 'search',
                'order'    => 2,
                'metadata' => ['duration' => '8 min', 'url' => '#'],
            ],
            [
                'type'     => 'tutorial',
                'title'    => 'Analytics Dashboard',
                'content'  => 'Understand your recruitment metrics and performance.',
                'category' => 'analytics',
                'order'    => 3,
                'metadata' => ['duration' => '6 min', 'url' => '#'],
            ],

            // Contact Info
            [
                'type'     => 'contact',
                'title'    => 'Support Email',
                'content'  => 'support@talenthub.com',
                'category' => 'email',
                'order'    => 1,
            ],
            [
                'type'     => 'contact',
                'title'    => 'Support Phone',
                'content'  => '+8801340424625',
                'category' => 'phone',
                'order'    => 2,
            ],
            [
                'type'     => 'contact',
                'title'    => 'Support Hours',
                'content'  => '9 AM - 6 PM EST',
                'category' => 'hours',
                'order'    => 3,
            ],
        ];

        foreach ($articles as $article) {
            HelpArticle::create($article);
        }
    }
}
