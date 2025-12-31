<?php

namespace Database\Factories;

use App\Models\AISuggestion;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AISuggestionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AISuggestion::class;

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
            'suggestion' => $this->faker->paragraph(5),
        ];
    }
}
