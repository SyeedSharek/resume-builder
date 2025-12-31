<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Resume;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users and resumes to link to
        $user = User::first() ?? User::factory()->create();
        $resume = Resume::first() ?? Resume::factory()->create(['user_id' => $user->id]);

        ActivityLog::factory()->count(20)->create([
            'causer_id' => $user->id,
            'causer_type' => User::class,
            'subject_id' => $resume->id,
            'subject_type' => Resume::class,
        ]);
    }
}