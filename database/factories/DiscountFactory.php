<?php

namespace Database\Factories;

use App\Models\Discount;
use Illuminate\Database\Eloquent\Factories\Factory;

class DiscountFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Discount::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->word . ' Discount',
            'code' => $this->faker->unique()->word . $this->faker->randomNumber(3),
            'type' => $this->faker->randomElement(['percentage', 'fixed']),
            'value' => $this->faker->numberBetween(5, 50),
            'starts_at' => $this->faker->dateTimeThisYear,
            'ends_at' => $this->faker->dateTimeThisYear('+1 year'),
        ];
    }
}
