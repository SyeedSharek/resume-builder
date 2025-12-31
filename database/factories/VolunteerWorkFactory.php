<?php

namespace Database\Factories;

use App\Models\VolunteerWork;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class VolunteerWorkFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = VolunteerWork::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'resume_id' => Resume::factory(),
            'organization' => $this->faker->company,
            'role' => $this->faker->jobTitle,
            'start_date' => $this->faker->dateTimeThisDecade,
            'end_date' => $this->faker->dateTimeThisDecade,
            'description' => $this->faker->paragraph,
        ];
    }
}
