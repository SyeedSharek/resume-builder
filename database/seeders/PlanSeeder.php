<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'description' => 'Perfect for getting started with resume building and job searching',
                'price' => 0.00,
                'duration_days' => 365, // Free forever
                'is_free' => true,
                'is_popular' => false,
                
                // Resume limits
                'max_resumes' => -1, // Unlimited free resumes
                'ai_resume_builder' => false,
                'max_premium_templates' => 0,
                
                // Job limits
                'max_job_applications' => -1, // Unlimited free job applications
                'premium_job_access' => false,
                
                // Course limits
                'max_course_enrollments' => -1, // Unlimited free course enrollments
                'premium_course_access' => false,
                'free_premium_courses' => 0,
                
                // Enterprise features
                'profile_advertising' => false,
                'priority_support' => false,
                
                'features' => [
                    'Unlimited resume creation with free templates',
                    'Apply to free job postings',
                    'Access to free courses',
                    'Basic profile management',
                    'Standard support'
                ],
                'status' => 'active'
            ],
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'description' => 'Enhanced features for serious job seekers and learners',
                'price' => 10.00,
                'duration_days' => 30,
                'is_free' => false,
                'is_popular' => true,
                
                // Resume limits
                'max_resumes' => 5,
                'ai_resume_builder' => true,
                'max_premium_templates' => 5,
                
                // Job limits
                'max_job_applications' => 5, // 5 premium job applications
                'premium_job_access' => true,
                
                // Course limits
                'max_course_enrollments' => -1, // Unlimited enrollments
                'premium_course_access' => true,
                'free_premium_courses' => 5,
                
                // Enterprise features
                'profile_advertising' => false,
                'priority_support' => false,
                
                'features' => [
                    'Create up to 5 AI-powered resumes',
                    'Access to 5 premium templates',
                    'Apply to premium job postings (5 free applications)',
                    '5 free premium course enrollments',
                    'Purchase additional premium courses',
                    'Priority email support'
                ],
                'status' => 'active'
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Complete solution for professionals and businesses',
                'price' => 29.00,
                'duration_days' => 30,
                'is_free' => false,
                'is_popular' => false,
                
                // Resume limits
                'max_resumes' => -1, // Unlimited
                'ai_resume_builder' => true,
                'max_premium_templates' => -1, // Unlimited
                
                // Job limits
                'max_job_applications' => -1, // Unlimited premium applications
                'premium_job_access' => true,
                
                // Course limits
                'max_course_enrollments' => -1, // Unlimited
                'premium_course_access' => true,
                'free_premium_courses' => -1, // All premium courses free
                
                // Enterprise features
                'profile_advertising' => true,
                'priority_support' => true,
                
                'features' => [
                    'Unlimited AI-powered resume creation',
                    'Access to all premium templates',
                    'Unlimited premium job applications',
                    'All premium courses included',
                    'Profile advertising to recruiters',
                    'Advanced analytics and insights',
                    'Priority phone and email support',
                    'Custom branding options'
                ],
                'status' => 'active'
            ]
        ];

        foreach ($plans as $planData) {
            Plan::create($planData);
        }
    }
}