<?php

namespace Database\Factories;

use App\Models\Offer;
use App\Models\JobApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

class OfferFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Offer::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'job_application_id' => JobApplication::factory(),
            'salary' => $this->faker->numberBetween(50000, 200000),
            'start_date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'notes' => $this->faker->paragraph,
        ];
    }
}
