<?php

namespace Database\Factories;

use App\Models\ResumeStyle;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResumeStyleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ResumeStyle::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->word . ' Style',
            'path' => 'styles/' . $this->faker->uuid . '.css',
        ];
    }
}
