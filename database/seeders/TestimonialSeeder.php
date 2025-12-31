<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'title' => 'Software Engineer',
                'company' => 'Google',
                'avatar' => 'img/testimonial/av-01.png',
                'content' => 'The AI resume builder helped me land my dream job at Google. The suggestions were spot-on and made my resume stand out from hundreds of applications.',
                'rating' => 5,
                'user_type' => 'customer',
                'is_featured' => true,
                'status' => 'approved'
            ],
            [
                'name' => 'Mike Chen',
                'title' => 'Course Instructor',
                'company' => 'Independent',
                'avatar' => 'img/testimonial/av-02.png',
                'content' => 'As an instructor, I\'ve earned over $10,000 teaching web development courses. The platform makes it easy to create and sell quality content.',
                'rating' => 5,
                'user_type' => 'instructor',
                'is_featured' => true,
                'status' => 'approved'
            ],
            [
                'name' => 'Lisa Wang',
                'title' => 'HR Manager',
                'company' => 'Microsoft',
                'avatar' => 'img/testimonial/av-03.png',
                'content' => 'We\'ve hired 50+ candidates through this platform. The quality of applicants and the streamlined process has saved us countless hours.',
                'rating' => 5,
                'user_type' => 'vendor',
                'is_featured' => true,
                'status' => 'approved'
            ],
            [
                'name' => 'Ahmed Rahman',
                'title' => 'UX Designer',
                'company' => 'Adobe',
                'avatar' => 'img/testimonial/av-04.png',
                'content' => 'The resume templates are modern and professional. I got 3 interview calls within a week of updating my resume.',
                'rating' => 5,
                'user_type' => 'customer',
                'is_featured' => false,
                'status' => 'approved'
            ],
            [
                'name' => 'Jennifer Smith',
                'title' => 'Marketing Specialist',
                'company' => 'HubSpot',
                'avatar' => 'img/testimonial/av-05.png',
                'content' => 'The job matching algorithm is incredibly accurate. I found my perfect role within 2 weeks of signing up.',
                'rating' => 5,
                'user_type' => 'customer',
                'is_featured' => false,
                'status' => 'approved'
            ],
            [
                'name' => 'David Kim',
                'title' => 'Data Science Instructor',
                'company' => 'Independent',
                'avatar' => 'img/testimonial/av-06.png',
                'content' => 'The course creation tools are intuitive and powerful. My students love the interactive content I can create.',
                'rating' => 5,
                'user_type' => 'instructor',
                'is_featured' => false,
                'status' => 'approved'
            ]
        ];

        
    }
}