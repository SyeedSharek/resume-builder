<?php
namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Video;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are lessons to link to
        $lesson = Lesson::first() ?? Lesson::factory()->create();

        Video::factory()->count(10)->create([
            'lesson_id' => $lesson->id,
        ]);
    }
}
