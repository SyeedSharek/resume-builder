<?php

namespace Database\Factories;

use App\Models\AIAnalysis;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AIAnalysisFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AIAnalysis::class;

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
            'analysis' => $this->faker->paragraph(5),
        ];
    }
}
