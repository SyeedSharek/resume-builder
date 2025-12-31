<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestEnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create instructor
        $instructor = User::where('email', 'instructor@example.com')->first();
        if (!$instructor) {
            $instructor = User::factory()->create([
                'name' => 'Test Instructor',
                'email' => 'instructor@example.com',
                'password' => bcrypt('password'),
            ]);
            $instructor->assignRole('instructor');
        }

        // Get or create students
        $students = [];
        for ($i = 1; $i <= 5; $i++) {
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

        // Get or create courses for the instructor
        $courses = Course::where('instructor_id', $instructor->id)->get();
        if ($courses->isEmpty()) {
            $courses = Course::factory()->count(3)->create([
                'instructor_id' => $instructor->id,
                'is_published' => true,
            ]);
        }

        // Create enrollments
        foreach ($courses as $course) {
            foreach ($students as $student) {
                Enrollment::firstOrCreate([
                    'user_id' => $student->id,
                    'course_id' => $course->id,
                ], [
                    'status' => 'approved'
                ]);
            }
        }
    }
}