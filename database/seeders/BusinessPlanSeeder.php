<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\ResumeTemplate;
use App\Models\JobListing;
use App\Models\Course;
use Illuminate\Database\Seeder;

class BusinessPlanSeeder extends Seeder
{
    public function run(): void
    {
        // Create Plans
        $this->createPlans();
        
        // Update Resume Templates
        $this->updateResumeTemplates();
        
        // Update Job Listings
        $this->updateJobListings();
        
        // Update Courses
        $this->updateCourses();
    }

    private function createPlans()
    {
        Plan::truncate();
        
        Plan::create([
            'name' => 'Basic',
            'slug' => 'basic',
            'description' => 'Perfect for getting started with resume building and job searching',
            'price' => 0.00,
            'duration_days' => 365,
            'is_free' => true,
            'is_popular' => false,
            'max_resumes' => -1,
            'ai_resume_builder' => false,
            'max_premium_templates' => 0,
            'max_job_applications' => -1,
            'premium_job_access' => false,
            'max_course_enrollments' => -1,
            'premium_course_access' => false,
            'free_premium_courses' => 0,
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
        ]);

        Plan::create([
            'name' => 'Premium',
            'slug' => 'premium',
            'description' => 'Enhanced features for serious job seekers and learners',
            'price' => 10.00,
            'duration_days' => 30,
            'is_free' => false,
            'is_popular' => true,
            'max_resumes' => 5,
            'ai_resume_builder' => true,
            'max_premium_templates' => 5,
            'max_job_applications' => 5,
            'premium_job_access' => true,
            'max_course_enrollments' => -1,
            'premium_course_access' => true,
            'free_premium_courses' => 5,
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
        ]);

        Plan::create([
            'name' => 'Enterprise',
            'slug' => 'enterprise',
            'description' => 'Complete solution for professionals and businesses',
            'price' => 29.00,
            'duration_days' => 30,
            'is_free' => false,
            'is_popular' => false,
            'max_resumes' => -1,
            'ai_resume_builder' => true,
            'max_premium_templates' => -1,
            'max_job_applications' => -1,
            'premium_job_access' => true,
            'max_course_enrollments' => -1,
            'premium_course_access' => true,
            'free_premium_courses' => -1,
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
        ]);
    }

    private function updateResumeTemplates()
    {
        // Mark some templates as premium
        ResumeTemplate::whereIn('id', [1, 2, 3])->update([
            'is_premium' => false,
            'price' => 0
        ]);

        ResumeTemplate::whereIn('id', [4, 5, 6, 7, 8])->update([
            'is_premium' => true,
            'price' => 5.00
        ]);
    }

    private function updateJobListings()
    {
        // Mark some jobs as premium
        JobListing::limit(10)->update([
            'is_premium' => false,
            'premium_price' => 0
        ]);

        JobListing::skip(10)->limit(5)->update([
            'is_premium' => true,
            'premium_price' => 2.00
        ]);
    }

    private function updateCourses()
    {
        // Mark some courses as premium
        Course::limit(5)->update(['is_premium' => false]);
        Course::skip(5)->limit(10)->update(['is_premium' => true]);
    }
}