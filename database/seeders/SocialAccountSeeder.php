<?php

namespace Database\Seeders;

use App\Models\SocialAccount;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class SocialAccountSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $providers = ['google', 'facebook', 'linkedin', 'github', 'twitter'];
        
        $users = User::all();

        foreach ($users as $user) {
            // Each user has 1-3 social accounts
            $accountCount = $faker->numberBetween(1, 3);
            $usedProviders = [];
            
            for ($i = 0; $i < $accountCount; $i++) {
                $provider = $faker->randomElement(array_diff($providers, $usedProviders));
                $usedProviders[] = $provider;
                
                $profileData = $this->generateProfileData($provider, $faker);
                
                SocialAccount::create([
                    'user_id' => $user->id,
                    'provider' => $provider,
                    'provider_id' => $faker->uuid,
                    'provider_token' => $faker->sha256,
                    'refresh_token' => $faker->optional(0.7)->sha256,
                    'token_expires_at' => $faker->optional(0.8)->dateTimeBetween('now', '+1 year'),
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => 'assets/images/avatar/default-avatar.webp',
                    'profile_data' => $profileData,
                    'status' => $faker->randomElement(['connected', 'connected', 'connected', 'disconnected']),
                    'last_used_at' => $faker->dateTimeThisYear,
                    'login_count' => $faker->numberBetween(1, 100),
                    'scopes' => $this->getScopesForProvider($provider),
                    'nickname' => $faker->optional(0.3)->userName,
                    'locale' => $faker->optional(0.5)->locale,
                    'timezone' => $faker->optional(0.4)->timezone,
                ]);
            }
        }
    }

    private function generateProfileData($provider, $faker)
    {
        return match($provider) {
            'google' => [
                'given_name' => $faker->firstName,
                'family_name' => $faker->lastName,
                'picture' => $faker->imageUrl(200, 200),
                'locale' => $faker->locale,
                'verified_email' => true,
            ],
            'facebook' => [
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'middle_name' => $faker->optional(0.3)->firstName,
                'name_format' => '{first} {last}',
                'short_name' => $faker->firstName,
            ],
            'linkedin' => [
                'firstName' => $faker->firstName,
                'lastName' => $faker->lastName,
                'profilePicture' => [
                    'displayImage' => $faker->imageUrl(200, 200)
                ],
            ],
            'github' => [
                'login' => $faker->userName,
                'avatar_url' => 'assets/images/avatar/default-avatar.webp',
                'html_url' => $faker->url,
                'name' => $faker->name,
                'company' => $faker->optional(0.4)->company,
                'blog' => $faker->optional(0.3)->url,
                'location' => $faker->optional(0.5)->city,
                'bio' => $faker->optional(0.6)->sentence,
            ],
            'twitter' => [
                'name' => $faker->name,
                'screen_name' => $faker->userName,
                'location' => $faker->optional(0.5)->city,
                'description' => $faker->optional(0.6)->sentence,
                'profile_image_url' => $faker->imageUrl(200, 200),
            ],
            default => [],
        };
    }

    private function getScopesForProvider($provider)
    {
        return match($provider) {
            'google' => ['openid', 'profile', 'email'],
            'facebook' => ['email', 'public_profile'],
            'linkedin' => ['r_liteprofile', 'r_emailaddress'],
            'github' => ['user:email', 'read:user'],
            'twitter' => ['tweet.read', 'users.read'],
            default => ['basic'],
        };
    }
}