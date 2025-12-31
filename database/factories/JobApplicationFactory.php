<?php

namespace Database\Factories;

use App\Models\JobApplication;
use App\Models\User;
use App\Models\JobListing;
use App\Models\Resume;
use App\Models\CoverLetter;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobApplicationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = JobApplication::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'job_id' => JobListing::factory(),
            'resume_id' => Resume::factory(),
            'cover_letter_id' => $this->faker->boolean(50) ? CoverLetter::factory() : null,
            'status' => $this->faker->randomElement(['pending', 'reviewed', 'interviewed', 'offered', 'rejected']),
        ];
    }
}
