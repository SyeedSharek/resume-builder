<?php

namespace Database\Factories;

use App\Models\View;
use App\Models\User; // Example of a viewable model
use App\Models\BlogPost; // Example of a viewable model
use Illuminate\Database\Eloquent\Factories\Factory;

class ViewFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = View::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $viewable = $this->faker->randomElement([
            BlogPost::class,
            // Add other viewable models here
        ]);

        return [
            'viewable_type' => $viewable,
            'viewable_id' => $viewable::factory(),
            'user_id' => User::factory(),
            'ip_address' => $this->faker->ipv4,
        ];
    }
}
