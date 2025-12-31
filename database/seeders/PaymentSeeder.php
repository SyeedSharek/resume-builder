<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Payment::insert([
            [
                'user_id' => 15,
                'amount' => 9.99,
                'currency' => 'USD',
                'payment_method' => 'stripe',
                'transaction_id' => 'ch_1LMN23abc',
                'status' => 'success',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 20,
                'amount' => 29.99,
                'currency' => 'USD',
                'payment_method' => 'bKash',
                'transaction_id' => 'trx_89345',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}