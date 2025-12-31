<?php

namespace Database\Factories;

use App\Models\CourseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseCategoryFactory extends Factory
{
    protected $model = CourseCategory::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true); // e.g., "Data Science"
        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(10),
            'icon' => $this->faker->randomElement(['bi-code', 'bi-briefcase', 'bi-brush', 'bi-globe']),
            'is_active' => $this->faker->boolean(90), // 90% active
            'parent_id' => null, // factories can later attach children
        ];
    }
}
