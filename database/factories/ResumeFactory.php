<?php

namespace Database\Factories;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResumeFactory extends Factory
{
    protected $model = Resume::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'template_id' => null,
            'title' => $this->faker->sentence(3),
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'address' => $this->faker->streetAddress,
            'city' => $this->faker->city,
            'country' => $this->faker->country,
            'postal_code' => $this->faker->postcode,
            'linkedin_url' => 'https://linkedin.com/in/' . $this->faker->userName,
            'website_url' => $this->faker->url,
            'summary' => $this->faker->paragraph,
            'profile_image' => null,
            'status' => $this->faker->randomElement(['draft', 'completed', 'published']),
            'custom_sections' => null,
            'view_count' => $this->faker->numberBetween(0, 100),
            'is_public' => $this->faker->boolean(30),
            'share_token' => $this->faker->unique()->regexify('[A-Za-z0-9]{32}'),
        ];
    }
}