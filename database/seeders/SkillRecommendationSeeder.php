<?php

namespace Database\Seeders;

use App\Models\SkillRecommendation;
use App\Models\User;
use App\Models\Resume;
use Illuminate\Database\Seeder;

class SkillRecommendationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users and resumes to link to
        $user = User::first() ?? User::factory()->create();
        $resume = Resume::first() ?? Resume::factory()->create(['user_id' => $user->id]);

        SkillRecommendation::factory()->count(5)->create([
            'user_id' => $user->id,
            'resume_id' => $resume->id,
        ]);
    }
}