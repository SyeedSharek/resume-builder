<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $instructors = User::where('role_id', 4)->get();
        
        foreach ($instructors as $instructor) {
            $courses = Course::where('instructor_id', $instructor->id)->get();
            
            foreach ($courses as $course) {
                $lessons = Lesson::where('course_id', $course->id)->take(3)->get();
                
                foreach ($lessons as $lesson) {
                    Assignment::create([
                        'course_id' => $course->id,
                        'lesson_id' => $lesson->id,
                        'title' => 'Assignment: ' . $lesson->title,
                        'description' => 'Complete the practical exercises related to ' . $lesson->title,
                        'instructions' => 'Please follow the guidelines provided in the lesson and submit your work.',
                        'max_score' => rand(50, 100),
                        'due_date' => now()->addDays(rand(7, 30)),
                        'is_published' => rand(0, 1),
                        'created_by' => $instructor->id,
                    ]);
                }
                
                // Create course-level assignments
                Assignment::create([
                    'course_id' => $course->id,
                    'lesson_id' => null,
                    'title' => 'Final Project: ' . $course->title,
                    'description' => 'Comprehensive project covering all course materials',
                    'instructions' => 'Create a complete project demonstrating your understanding of the course concepts.',
                    'max_score' => 100,
                    'due_date' => now()->addDays(rand(30, 60)),
                    'is_published' => true,
                    'created_by' => $instructor->id,
                ]);
            }
        }
    }
}