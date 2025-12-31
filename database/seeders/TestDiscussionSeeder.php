<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\DiscussionForum;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestDiscussionSeeder extends Seeder
{
    public function run(): void
    {
        // Get instructor
        $instructor = User::where('email', 'instructor@example.com')->first();
        if (!$instructor) {
            $instructor = User::factory()->create([
                'name' => 'Test Instructor',
                'email' => 'instructor@example.com',
                'password' => bcrypt('password'),
            ]);
            $instructor->assignRole('instructor');
        }

        // Get students
        $students = [];
        for ($i = 1; $i <= 3; $i++) {
            $student = User::where('email', "student{$i}@example.com")->first();
            if (!$student) {
                $student = User::factory()->create([
                    'name' => "Student {$i}",
                    'email' => "student{$i}@example.com",
                    'password' => bcrypt('password'),
                ]);
                $student->assignRole('customer');
            }
            $students[] = $student;
        }

        // Get courses
        $courses = Course::where('instructor_id', $instructor->id)->get();
        if ($courses->isEmpty()) {
            $courses = Course::factory()->count(2)->create([
                'instructor_id' => $instructor->id,
                'is_published' => true,
            ]);
        }

        // Create discussions
        foreach ($courses as $course) {
            foreach ($students as $student) {
                DiscussionForum::firstOrCreate([
                    'course_id' => $course->id,
                    'user_id' => $student->id,
                    'title' => "Question about {$course->title}",
                ], [
                    'content' => 'I have a question about this course. Can you help me understand the concepts better?',
                    'is_resolved' => rand(0, 1),
                    'views' => rand(1, 50)
                ]);
            }
        }
    }
}