<?php

namespace Database\Factories;

use App\Models\Interview;
use App\Models\JobApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

class InterviewFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Interview::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'job_application_id' => JobApplication::factory(),
            'scheduled_at' => $this->faker->dateTimeBetween('now', '+1 month'),
            'location' => $this->faker->address,
            'notes' => $this->faker->paragraph,
        ];
    }
}
