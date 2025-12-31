<?php
namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Course::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $title = $this->faker->sentence;

        return [
            'course_category_id' => CourseCategory::factory(),
            'instructor_id'      => \App\Models\User::whereHas('roles', function($q) { $q->where('name', 'instructor'); })->inRandomOrder()->first()?->id ?? 1,
            'title'              => $title,
            'slug'               => Str::slug($title),
            'description'        => $this->faker->paragraph,
            'thumbnail'          => $this->faker->imageUrl(),
            'price'              => $this->faker->numberBetween(10, 500),
        ];
    }
}
