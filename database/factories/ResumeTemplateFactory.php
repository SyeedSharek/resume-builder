<?php

namespace Database\Factories;

use App\Models\ResumeTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResumeTemplateFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ResumeTemplate::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->word . ' Template',
            'path' => 'templates/' . $this->faker->uuid . '.blade.php',
            'thumbnail' => 'thumbnails/' . $this->faker->uuid . '.png',
        ];
    }
}
