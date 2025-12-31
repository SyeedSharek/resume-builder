<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $countries = ['USA', 'Canada', 'UK', 'Germany', 'Australia', 'France', 'India', 'Japan'];
        $cities = ['New York', 'London', 'Toronto', 'Sydney', 'Berlin', 'Paris', 'Tokyo', 'Mumbai'];

        $customerRoleId = \App\Models\Role::where('name', 'customer')->value('id');
        $users = User::get();

        if ($users->isEmpty()) {
            // Create some regular users first
            for ($i = 0; $i < 50; $i++) {
                User::factory()->create([
                    'role_id' => $customerRoleId,
                    'email' => 'user' . ($i + 1) . '@example.com'
                ]);
            }
            $users = User::where('role_id', $customerRoleId)->get();
        }

        foreach ($users as $user) {
            $completionPercentage = $faker->numberBetween(30, 100);

            Profile::create([
                'user_id' => $user->id,
                'title' => $faker->jobTitle,
                'summary' => $faker->paragraphs(3, true),
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'middle_name' => $faker->optional(0.3)->firstName,
                'date_of_birth' => $faker->dateTimeBetween('-60 years', '-18 years'),
                'gender' => $faker->randomElement(['male', 'female', 'other']),
                // 'profile_photo' => 'profiles/' . basename($faker->image(storage_path('app/public/profiles'), 200, 200, 'people', false)),
                // 'cover_photo' => 'covers/' . basename($faker->image(storage_path('app/public/covers'), 1200, 400, 'nature', false)),
                'phone' => $faker->phoneNumber,
                'alternate_phone' => $faker->optional(0.3)->phoneNumber,
                'address_line_1' => $faker->streetAddress,
                'address_line_2' => $faker->optional(0.4)->secondaryAddress,
                'city' => $faker->randomElement($cities),
                'state' => $faker->state,
                'country' => $faker->randomElement($countries),
                'postal_code' => $faker->postcode,
                'timezone' => $faker->timezone,
                'current_salary' => $faker->numberBetween(30000, 150000),
                'expected_salary' => $faker->numberBetween(40000, 200000),
                'salary_currency' => 'USD',
                'salary_type' => 'yearly',
                'employment_type' => $faker->randomElement(['full_time', 'part_time', 'contract']),
                'current_job_title' => $faker->jobTitle,
                'current_company' => $faker->company,
                'experience_level' => $faker->randomElement(['entry', 'mid', 'senior']),
                'total_experience_years' => $faker->numberBetween(0, 20),
                'total_experience_months' => $faker->numberBetween(0, 11),
                'linkedin_url' => $faker->optional(0.7)->url,
                'github_url' => $faker->optional(0.5)->url,
                'twitter_url' => $faker->optional(0.4)->url,
                'portfolio_url' => $faker->optional(0.3)->url,
                'website_url' => $faker->optional(0.2)->url,
                'other_social_links' => $faker->optional(0.2)->passthrough([
                    'dribbble' => $faker->url,
                    'behance' => $faker->url,
                ]),
                'job_preferences' => [
                    'preferred_locations' => [$faker->city, $faker->city],
                    'remote_preference' => $faker->randomElement(['remote', 'hybrid', 'onsite']),
                    'industries' => [$faker->word, $faker->word],
                ],
                'profile_completion' => $this->getCompletionLevel($completionPercentage),
                'completion_percentage' => $completionPercentage,
                'is_verified' => $faker->boolean(30),
                'verified_at' => $faker->optional(0.3)->dateTimeThisYear,
                'visibility' => $faker->randomElement(['public', 'connections_only']),
                'is_searchable' => $faker->boolean(80),
                'available_for_work' => $faker->boolean(70),
                'open_to_relocation' => $faker->boolean(40),
                'open_to_remote' => $faker->boolean(80),
                'profile_views' => $faker->numberBetween(0, 1000),
                'resume_views' => $faker->numberBetween(0, 500),
                'connection_count' => $faker->numberBetween(0, 500),
            ]);
        }
    }

    private function getCompletionLevel($percentage)
    {
        if ($percentage >= 90) return 'complete';
        if ($percentage >= 70) return 'advanced';
        if ($percentage >= 40) return 'intermediate';
        return 'basic';
    }
}
