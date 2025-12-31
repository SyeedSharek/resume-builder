<?php

namespace Database\Seeders;

use App\Models\AIRequestLog;
use App\Models\User;
use App\Models\AIProvider;
use Illuminate\Database\Seeder;

class AIRequestLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users and AI providers to link to
        $user = User::first() ?? User::factory()->create();
        $aiProvider = AIProvider::first() ?? AIProvider::factory()->create();

        AIRequestLog::factory()->count(10)->create([
            'user_id' => $user->id,
            'a_i_provider_id' => $aiProvider->id,
        ]);
    }
}