<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = Lesson::latest()->take(10)->get();
        
        foreach ($lessons as $lesson) {
            Quiz::create([
                'lesson_id' => $lesson->id,
                'title' => 'Quiz: ' . $lesson->title,
                'description' => 'Test your understanding of ' . $lesson->title,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}