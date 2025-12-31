<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\QuizAttempt;

class QuizAttemptSeeder extends Seeder
{
    public function run(): void
    {
        if (class_exists('Database\Factories\QuizAttemptFactory')) {
            QuizAttempt::factory(25)->create();
        }
    }
}