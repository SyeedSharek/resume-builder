<?php

namespace Database\Seeders;

use App\Models\TicketReply;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketReplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are support tickets and users to link to
        $supportTicket = SupportTicket::first() ?? SupportTicket::factory()->create();
        $user = User::first() ?? User::factory()->create();

        TicketReply::factory()->count(5)->create([
            'support_ticket_id' => $supportTicket->id,
            'user_id' => $user->id,
        ]);
    }
}