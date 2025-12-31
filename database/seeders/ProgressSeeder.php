<?php

namespace Database\Seeders;

use App\Models\Progress;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class ProgressSeeder extends Seeder
{
    public function run(): void
    {
        // Get course enrollments
        $enrollments = CourseEnrollment::with(['course', 'user'])->get();
        
        foreach ($enrollments as $enrollment) {
            // Get lessons for this course
            $lessons = Lesson::where('course_id', $enrollment->course_id)->get();
            
            if ($lessons->isEmpty()) {
                continue;
            }
            
            // Create progress for some lessons
            $selectedLessons = $lessons->random(min(rand(1, 3), $lessons->count()));
            
            foreach ($selectedLessons as $lesson) {
                $completed = rand(0, 1) === 1;
                
                Progress::create([
                    'user_id' => $enrollment->user_id,
                    'course_id' => $enrollment->course_id,
                    'lesson_id' => $lesson->id,
                    'completed' => $completed,
                    'created_at' => now()->subDays(rand(1, 60)),
                    'updated_at' => now()->subDays(rand(0, 30))
                ]);
            }
        }
    }
}