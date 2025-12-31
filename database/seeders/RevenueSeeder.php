<?php

namespace Database\Seeders;

use App\Models\Revenue;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class RevenueSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::limit(10)->get();
        
        $revenues = [
            [
                'user_id' => $users->random()->id ?? null,
                'source_type' => 'subscription',
                'source_id' => 1,
                'amount' => 29.99,
                'currency' => 'USD',
                'commission_rate' => 10.00,
                'commission_amount' => 2.99,
                'net_amount' => 27.00,
                'payment_method' => 'Stripe',
                'transaction_id' => 'txn_' . uniqid(),
                'status' => 'completed',
                'revenue_date' => Carbon::now()->subDays(1),
                'description' => 'Monthly subscription payment'
            ],
            [
                'user_id' => $users->random()->id ?? null,
                'source_type' => 'course',
                'source_id' => 2,
                'amount' => 99.99,
                'currency' => 'USD',
                'commission_rate' => 15.00,
                'commission_amount' => 14.99,
                'net_amount' => 85.00,
                'payment_method' => 'PayPal',
                'transaction_id' => 'pp_' . uniqid(),
                'status' => 'completed',
                'revenue_date' => Carbon::now()->subDays(2),
                'description' => 'Course purchase - Advanced Laravel Development'
            ],
            [
                'user_id' => $users->random()->id ?? null,
                'source_type' => 'job_posting',
                'source_id' => 3,
                'amount' => 199.00,
                'currency' => 'USD',
                'commission_rate' => 5.00,
                'commission_amount' => 9.95,
                'net_amount' => 189.05,
                'payment_method' => 'Stripe',
                'transaction_id' => 'job_' . uniqid(),
                'status' => 'completed',
                'revenue_date' => Carbon::now()->subDays(3),
                'description' => 'Premium job posting fee'
            ],
            [
                'user_id' => $users->random()->id ?? null,
                'source_type' => 'commission',
                'source_id' => null,
                'amount' => 50.00,
                'currency' => 'USD',
                'commission_rate' => 0.00,
                'commission_amount' => 0.00,
                'net_amount' => 50.00,
                'payment_method' => 'Bank Transfer',
                'transaction_id' => 'comm_' . uniqid(),
                'status' => 'pending',
                'revenue_date' => Carbon::now()->subHours(6),
                'description' => 'Referral commission payment'
            ],
            [
                'user_id' => null,
                'source_type' => 'other',
                'source_id' => null,
                'amount' => 25.00,
                'currency' => 'EUR',
                'commission_rate' => 0.00,
                'commission_amount' => 0.00,
                'net_amount' => 25.00,
                'payment_method' => 'Stripe',
                'transaction_id' => 'misc_' . uniqid(),
                'status' => 'completed',
                'revenue_date' => Carbon::now()->subDays(5),
                'description' => 'One-time service fee'
            ]
        ];

        foreach ($revenues as $revenue) {
            Revenue::create($revenue);
        }

        // Create additional random revenue records with different years
        for ($i = 0; $i < 50; $i++) {
            $year = rand(2020, 2024);
            $month = rand(1, 12);
            $day = rand(1, 28);
            
            Revenue::create([
                'user_id' => $users->random()->id ?? null,
                'source_type' => collect(['subscription', 'course', 'job_posting', 'commission', 'other'])->random(),
                'source_id' => rand(1, 100),
                'amount' => rand(1000, 50000) / 100, // Random amount between 10.00 and 500.00
                'currency' => 'USD',
                'commission_rate' => rand(0, 2000) / 100, // Random rate between 0% and 20%
                'commission_amount' => 0, // Will be calculated
                'net_amount' => 0, // Will be calculated
                'payment_method' => collect(['Stripe', 'PayPal', 'Bank Transfer', 'Credit Card'])->random(),
                'transaction_id' => 'txn_' . uniqid(),
                'status' => 'completed', // Make most records completed for chart
                'revenue_date' => Carbon::create($year, $month, $day),
                'description' => 'Revenue record for year ' . $year . ' #' . ($i + 1)
            ]);
        }

        // Update commission and net amounts for all records
        Revenue::all()->each(function ($revenue) {
            $revenue->commission_amount = ($revenue->amount * $revenue->commission_rate) / 100;
            $revenue->net_amount = $revenue->amount - $revenue->commission_amount;
            $revenue->save();
        });
        
        $this->command->info('Revenue seeder completed. Total records: ' . Revenue::count());
        $this->command->info('Completed revenue records: ' . Revenue::where('status', 'completed')->count());
        $this->command->info('Years with data: ' . Revenue::selectRaw('YEAR(revenue_date) as year')->distinct()->pluck('year')->implode(', '));
    }
}