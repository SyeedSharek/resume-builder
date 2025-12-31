<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        // Ensure at least one user and one course exist
        $user = User::first() ?? User::factory()->create();
        $course = Course::first() ?? Course::factory()->create();

        // Create 10 enrollments with active status
        for ($i = 0; $i < 10; $i++) {
            Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'status' => 'active',
                'progress_percentage' => rand(0, 100),
            ]);
        }
    }
}
