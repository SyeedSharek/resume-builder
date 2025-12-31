<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users to link to
        $user = User::first() ?? User::factory()->create();

        Notification::factory()->count(10)->create([
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
        ]);
    }
}