<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Chapter;
use App\Models\Lesson;
use Illuminate\Support\Str;

class LessonSeeder extends Seeder
{
    public function run()
    {
        $chapters = Chapter::all();

        foreach ($chapters as $chapter) {
            $lessonCount = rand(5, 10);

            for ($i = 1; $i <= $lessonCount; $i++) {
                $title = "Lesson {$i}: Getting Started with " . $chapter->title;
                Lesson::create([
                    'user_id' => 1, // Assuming a user with ID 1 exists
                    'course_id' => $chapter->course_id,
                    'chapter_id' => $chapter->id,
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'description' => "This is a brief description for lesson {$i} of chapter \"" . $chapter->title . "\",",
                    'content' => "This is the main content for lesson {$i}. Here we would have a more detailed explanation, code examples, or video embeds. For now, this is a placeholder to ensure the data structure is correct and the application can render it.",
                    'video_duration' => rand(5, 20) . ' minutes',
                    'video_url' => 'https://www.youtube.com/watch?v=FQdaUv95mR8',
                    'order' => $i,
                    'is_published' => true,
                    'is_free' => ($i == 1),
                    'created_by' => 1, // Assuming a user with ID 1 exists
                    'updated_by' => 1, // Assuming a user with ID 1 exists
                ]);
            }
        }
    }
}
