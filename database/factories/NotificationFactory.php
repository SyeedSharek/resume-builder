<?php

namespace Database\Factories;

use App\Models\Notification;
use App\Models\User; // Example of a notifiable model
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Notification::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $notifiable = $this->faker->randomElement([
            User::class,
            // Add other notifiable models here
        ]);

        return [
            'id' => $this->faker->uuid,
            'type' => $this->faker->word,
            'notifiable_type' => $notifiable,
            'notifiable_id' => $notifiable::factory(),
            'data' => ['message' => $this->faker->sentence],
            'read_at' => $this->faker->boolean(50) ? $this->faker->dateTimeThisYear : null,
        ];
    }
}
