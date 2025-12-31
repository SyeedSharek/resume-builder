<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Category::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $type = $this->faker->randomElement(Category::TYPES);
        $name = $this->faker->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'type' => $type,
            'description' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * State helper for skill type.
     */
    public function skill()
    {
        return $this->state(fn(array $attributes) => ['type' => 'skill']);
    }
}