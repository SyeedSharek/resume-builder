<?php

namespace Database\Factories;

use App\Models\Publication;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PublicationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Publication::class;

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
            'title' => $this->faker->sentence,
            'publisher' => $this->faker->company,
            'publication_date' => $this->faker->dateTimeThisDecade,
            'url' => $this->faker->url,
            'description' => $this->faker->paragraph,
        ];
    }
}
