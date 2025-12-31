<?php

namespace Database\Factories;

use App\Models\JobListing;
use App\Models\Company;
use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class JobListingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = JobListing::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $title = $this->faker->jobTitle;

        return [
            'company_id' => Company::factory(),
            'job_category_id' => JobCategory::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => $this->faker->paragraph(5),
            'location' => $this->faker->city,
            'employment_type' => $this->faker->randomElement(['full-time', 'part-time', 'contract', 'temporary', 'internship']),
            'salary' => $this->faker->numberBetween(30000, 150000),
        ];
    }
}
