<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestCourseSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create a course category
        $category = CourseCategory::firstOrCreate([
            'name' => 'Web Development'
        ], [
            'slug' => 'web-development',
            'description' => 'Learn web development skills'
        ]);

        // Get the first instructor user or create one
        $instructor = User::whereHas('roles', function($query) {
            $query->where('name', 'instructor');
        })->first();

        if (!$instructor) {
            // If no instructor exists, use the first user
            $instructor = User::first();
        }

        if ($instructor) {
            Course::create([
                'course_category_id' => $category->id,
                'instructor_id' => $instructor->id,
                'title' => 'Laravel Fundamentals',
                'slug' => 'laravel-fundamentals-' . uniqid(),
                'short_description' => 'Learn Laravel from scratch',
                'description' => 'A comprehensive course on Laravel framework covering all the basics and advanced topics.',
                'level' => 'Beginner',
                'duration' => 120,
                'price' => 99.99,
                'is_published' => true,
                'created_by' => $instructor->id,
            ]);
        }
    }
}