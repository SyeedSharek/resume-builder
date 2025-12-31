<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseReview;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            'Excellent course! Very comprehensive and well-structured.',
            'Great instructor and clear explanations. Highly recommended!',
            'Good content but could use more practical examples.',
            'Perfect for beginners. Easy to follow and understand.',
            'Advanced concepts explained in a simple way. Love it!',
            'The assignments were challenging but very helpful.',
            'Best course I have taken on this topic so far.',
            'Could be improved with more interactive content.',
            'Instructor is very knowledgeable and responsive.',
            'Great value for money. Worth every penny!'
        ];

        $enrollments = Enrollment::with(['course', 'user'])->get();
        
        foreach ($enrollments as $enrollment) {
            // Only 70% of enrolled students leave reviews
            if (rand(1, 10) <= 7) {
                CourseReview::updateOrCreate(
                    [
                        'course_id' => $enrollment->course_id,
                        'student_id' => $enrollment->user_id,
                    ],
                    [
                        'rating' => rand(3, 5), // Most reviews are positive
                        'review' => $reviews[array_rand($reviews)],
                        'is_approved' => true,
                    ]
                );
            }
        }
    }
}