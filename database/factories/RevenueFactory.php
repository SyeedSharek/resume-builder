<?php

namespace Database\Factories;

use App\Models\Revenue;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RevenueFactory extends Factory
{
    protected $model = Revenue::class;

    public function definition(): array
    {
        $amount = $this->faker->randomFloat(2, 10, 500);
        $commissionRate = $this->faker->randomFloat(2, 0, 20);
        $commissionAmount = ($amount * $commissionRate) / 100;
        $netAmount = $amount - $commissionAmount;

        return [
            'user_id' => User::factory(),
            'source_type' => $this->faker->randomElement(['subscription', 'course', 'job_posting', 'commission', 'other']),
            'source_id' => $this->faker->optional()->numberBetween(1, 1000),
            'amount' => $amount,
            'currency' => $this->faker->randomElement(['USD', 'EUR', 'GBP']),
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
            'net_amount' => $netAmount,
            'payment_method' => $this->faker->randomElement(['Stripe', 'PayPal', 'Bank Transfer', 'Credit Card']),
            'transaction_id' => 'txn_' . $this->faker->unique()->uuid,
            'status' => $this->faker->randomElement(['pending', 'completed', 'failed', 'refunded']),
            'revenue_date' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'description' => $this->faker->optional()->sentence(),
            'metadata' => $this->faker->optional()->randomElement([
                ['source' => 'web', 'campaign' => 'summer2024'],
                ['affiliate_id' => $this->faker->uuid, 'referrer' => 'partner'],
                null
            ])
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function subscription(): static
    {
        return $this->state(fn (array $attributes) => [
            'source_type' => 'subscription',
            'amount' => $this->faker->randomElement([29.99, 49.99, 99.99]),
        ]);
    }

    public function course(): static
    {
        return $this->state(fn (array $attributes) => [
            'source_type' => 'course',
            'amount' => $this->faker->randomFloat(2, 50, 300),
        ]);
    }
}