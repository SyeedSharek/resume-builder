<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LessonFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Lesson::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $title = $this->faker->sentence;

        return [
            'course_id' => Course::factory(),
            'user_id' => \App\Models\User::whereHas('roles', function($q) { $q->where('name', 'instructor'); })->inRandomOrder()->first()?->id ?? 1,
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => $this->faker->paragraph,
        ];
    }
}
