<?php

namespace Database\Factories;

use App\Models\SkillRecommendation;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SkillRecommendationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SkillRecommendation::class;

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
            'skill' => $this->faker->word,
        ];
    }
}
