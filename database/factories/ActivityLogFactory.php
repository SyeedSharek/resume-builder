<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\User; // Example of a causer model
use App\Models\Resume; // Example of a subject model
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityLogFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ActivityLog::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $subject = $this->faker->randomElement([
            Resume::class,
            // Add other subject models here
        ]);

        $causer = $this->faker->randomElement([
            User::class,
            // Add other causer models here
        ]);

        return [
            'log_name' => $this->faker->word,
            'description' => $this->faker->sentence,
            'subject_type' => $subject,
            'subject_id' => $subject::factory(),
            'causer_type' => $causer,
            'causer_id' => $causer::factory(),
            'properties' => ['ip_address' => $this->faker->ipv4],
        ];
    }
}
