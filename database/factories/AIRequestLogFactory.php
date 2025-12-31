<?php

namespace Database\Factories;

use App\Models\AIRequestLog;
use App\Models\AIProvider;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AIRequestLogFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AIRequestLog::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'a_i_provider_id' => AIProvider::factory(),
            'request' => $this->faker->paragraph(2),
            'response' => $this->faker->paragraph(2),
        ];
    }
}
