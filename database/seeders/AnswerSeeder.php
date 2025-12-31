<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Database\Seeder;

class AnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are questions to link to
        $question = Question::first() ?? Question::factory()->create();

        Answer::factory()->count(4)->create([
            'question_id' => $question->id,
            'is_correct' => false, // Default to false, one will be true
        ]);

        // Ensure one correct answer
        Answer::factory()->create([
            'question_id' => $question->id,
            'is_correct' => true,
        ]);
    }
}