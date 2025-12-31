<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PayoutsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        foreach (range(1,20) as $index) {
            DB::table('payouts')->insert([
                'user_id' => $faker->numberBetween(1, 10),
                'amount' => $faker->randomFloat(2, 10, 1000),
                'status' => $faker->randomElement(['pending', 'processing', 'completed', 'failed']),
                'payment_method' => $faker->randomElement(['paypal', 'bank_transfer', 'credit_card', null]),
                'payment_details' => $faker->text(200),
                'requested_at' => $faker->dateTimeBetween('-1 year', 'now'),
                'processed_at' => $faker->dateTimeBetween('-1 year', 'now'),
                'notes' => $faker->text(500),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}