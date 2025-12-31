<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CourseEnrollment>
 */
class CourseEnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $customer = User::where('role_id',2)->first();

        return [
            'user_id' => $customer ? $customer->id : User::factory()->create()->id,
            'course_id' => Course::inRandomOrder()->first()->id,
            'enrollment_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'completion_date' => $this->faker->optional(0.7)->dateTimeBetween('-6 months', 'now'),
            'status' => $this->faker->randomElement(['enrolled', 'completed', 'dropped']),
        ];
    }
}
