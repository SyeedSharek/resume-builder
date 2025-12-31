<?php

namespace Database\Seeders;

use App\Models\SearchHistory;
use App\Models\User;
use Illuminate\Database\Seeder;

class SearchHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users to link to
        $user = User::first() ?? User::factory()->create();

        SearchHistory::factory()->count(10)->create([
            'user_id' => $user->id,
        ]);
    }
}