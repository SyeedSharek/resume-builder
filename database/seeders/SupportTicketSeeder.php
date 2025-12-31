<?php

namespace Database\Seeders;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Seeder;

class SupportTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users to link to
        $user = User::first() ?? User::factory()->create();

        SupportTicket::factory()->count(10)->create([
            'user_id' => $user->id,
        ]);
    }
}