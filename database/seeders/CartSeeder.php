<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users to link to
        $user = User::first() ?? User::factory()->create();

        Cart::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);
    }
}