<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users to link to
        $user = User::first() ?? User::factory()->create();

        Order::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);
    }
}