<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Chapter;
use Illuminate\Support\Str;

class ChapterSeeder extends Seeder
{
    public function run()
    {
        $courses = Course::all();

        foreach ($courses as $course) {
            for ($i = 1; $i <= 5; $i++) {
                $title = "Chapter {$i}: Introduction to " . $course->title;
                Chapter::create([
                    'course_id' => $course->id,
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'description' => "This is the description for chapter {$i} of the course " . $course->title,
                    'order' => $i,
                    'is_published' => true,
                    'created_by' => 1, // Assuming a user with ID 1 exists
                    'updated_by' => 1, // Assuming a user with ID 1 exists
                ]);
            }
        }
    }
}