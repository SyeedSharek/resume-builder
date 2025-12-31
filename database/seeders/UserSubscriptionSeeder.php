<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class UserSubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some customer users
        $customers = User::whereHas('roles', function ($q) {
            $q->where('name', 'customer');
        })->take(20)->get();

        $plans = Plan::all();

        if ($customers->isEmpty() || $plans->isEmpty()) {
            return;
        }

        foreach ($customers as $user) {
            // Randomly assign 0-2 subscriptions per user
            $count = rand(0, 2);
            for ($i = 0; $i < $count; $i++) {
                $plan = $plans->random();

                // Random start date within the last 60 days
                $start = Carbon::now()->subDays(rand(0, 60));
                $end = (clone $start)->addDays($plan->duration_days ?? 30);

                Subscription::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'start_date' => $start,
                    'end_date' => $end,
                    'status' => $end->isFuture() ? 'active' : 'expired',
                    'auto_renew' => (bool) rand(0, 1),
                    'payment_gateway' => Arr::random(['stripe', 'paypal', 'razorpay', null]),
                ]);
            }
        }
    }
}