<?php

namespace Database\Seeders;

use App\Models\Download;
use App\Models\User;
use App\Models\Resume;
use Illuminate\Database\Seeder;

class DownloadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users and resumes to link to
        $user = User::first() ?? User::factory()->create();
        $resume = Resume::first() ?? Resume::factory()->create(['user_id' => $user->id]);

        Download::factory()->count(10)->create([
            'user_id' => $user->id,
            'downloadable_type' => Resume::class,
            'downloadable_id' => $resume->id,
        ]);
    }
}