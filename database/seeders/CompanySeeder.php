<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $industries = ['Technology', 'Healthcare', 'Finance', 'Education', 'Manufacturing', 'Retail', 'Hospitality', 'Construction'];
        $countries = ['USA', 'Canada', 'UK', 'Germany', 'Australia', 'Japan', 'France', 'India'];

        // Get users with vendor role (used as companies) or users without role
        $companyRoleId = \App\Models\Role::where('name', 'vendor')->value('id');
        $users = User::where('role_id', $companyRoleId)->orWhereNull('role_id')->get();

        if ($users->isEmpty()) {
            // Create some company users first
            for ($i = 0; $i < 20; $i++) {
                User::factory()->create([
                    'role_id' => $companyRoleId,
                    'email' => 'company' . ($i + 1) . '@example.com'
                ]);
            }
            $users = User::where('role_id', $companyRoleId)->get();
        }

        foreach ($users as $user) {
            $companySizeRange = $faker->randomElement(['1-10', '11-50', '51-200', '201-500', '501-1000', '1000+']);

            Company::create([
                'user_id' => $user->id,
                'name' => $faker->company,
                'slug' => $faker->slug,
                'email' => $faker->companyEmail,
                'phone' => $faker->phoneNumber,
                'website' => $faker->url,
                'description' => $faker->paragraphs(3, true),
                // 'logo' => 'companies/logos/' . basename($faker->image(storage_path('app/public/companies/logos'), 200, 200, null, false)),
                // 'cover_image' => 'companies/covers/' . basename($faker->image(storage_path('app/public/companies/covers'), 1200, 400, null, false)),
                'industry' => $faker->randomElement($industries),
                'company_size' => $faker->numberBetween(5, 5000),
                'company_size_range' => $companySizeRange,
                'founded_year' => $faker->numberBetween(1990, 2023),
                'address' => $faker->streetAddress,
                'city' => $faker->city,
                'state' => $faker->state,
                'country' => $faker->randomElement($countries),
                'postal_code' => $faker->postcode,
                'timezone' => $faker->timezone,
                'social_links' => json_encode([
                    'linkedin' => $faker->url,
                    'twitter' => $faker->url,
                    'facebook' => $faker->url,
                ]),
                'tags' => json_encode($faker->words(5)),
                'verification_status' => $faker->randomElement(['pending', 'verified', 'rejected']),
                'verified_at' => $faker->optional(0.7)->dateTimeThisYear,
                'status' => $faker->randomElement(['active', 'inactive']),
                'rating' => $faker->randomFloat(2, 0, 5),
                'review_count' => $faker->numberBetween(0, 100),
                'job_count' => $faker->numberBetween(0, 50),
                'view_count' => $faker->numberBetween(0, 1000),
                'is_featured' => $faker->boolean(20),
                'featured_until' => $faker->optional(0.3)->dateTimeBetween('now', '+1 year'),
                'tax_id' => $faker->optional(0.5)->bothify('##-#######'),
                'registration_number' => $faker->optional(0.5)->bothify('REG#####'),
            ]);
        }

        // Create some featured companies
        Company::where('is_featured', true)->take(5)->update([
            'featured_until' => now()->addMonths(3)
        ]);
    }
}
