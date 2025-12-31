<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompanyFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Company::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $name = $this->faker->company;

        return [
            'user_id' => User::factory(),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->word,
            'email' => $this->faker->unique()->companyEmail,
            'phone' => $this->faker->phoneNumber,
            'website' => $this->faker->url,
            'description' => $this->faker->paragraph,
            'logo' => 'companies/logos/' . basename($this->faker->image(storage_path('app/public/companies/logos'), 200, 200, null, false)),
            'cover_image' => 'companies/covers/' . basename($this->faker->image(storage_path('app/public/companies/covers'), 1200, 400, null, false)),
            'industry' => $this->faker->word,
            'company_size' => $this->faker->numberBetween(1, 1000),
            'company_size_range' => $this->faker->randomElement(['1-10', '11-50', '51-200', '201-500', '501-1000', '1000+']),
            'founded_year' => $this->faker->year,
            'address' => $this->faker->address,
            'city' => $this->faker->city,
            'state' => $this->faker->state,
            'country' => $this->faker->country,
            'postal_code' => $this->faker->postcode,
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'timezone' => $this->faker->timezone,
            'social_links' => [],
            'tags' => [],
            'verification_status' => $this->faker->randomElement(['pending', 'verified', 'rejected']),
            'verified_at' => $this->faker->dateTimeThisYear,
            'status' => $this->faker->randomElement(['active', 'inactive', 'suspended']),
            'rating' => $this->faker->randomFloat(2, 0, 5),
            'review_count' => $this->faker->numberBetween(0, 100),
            'job_count' => $this->faker->numberBetween(0, 50),
            'view_count' => $this->faker->numberBetween(0, 1000),
            'is_featured' => $this->faker->boolean,
            'featured_until' => $this->faker->dateTimeThisYear('+1 year'),
            'tax_id' => $this->faker->uuid,
            'registration_number' => $this->faker->uuid,
        ];
    }
}
