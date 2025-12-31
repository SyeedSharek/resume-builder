<?php

namespace Database\Factories;

use App\Models\Video;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class VideoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Video::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'lesson_id' => Lesson::factory(),
            'title' => $this->faker->sentence,
            'path' => $this->faker->url,
            'duration' => $this->faker->numberBetween(60, 3600),
        ];
    }
}
