<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'avatar' => $this->faker->imageUrl(100, 100, 'people'),
            'phone' => $this->faker->phoneNumber(),
            'status' => 'active',
            'role' => $this->faker->randomElement(['super_admin', 'admin', 'moderator']),
            'permissions' => json_encode(['users.read', 'users.create', 'users.update']),
            'timezone' => $this->faker->timezone(),
            'remember_token' => Str::random(10),
            'last_login_at' => $this->faker->dateTimeThisYear(),
            'last_login_ip' => $this->faker->ipv4(),
        ];
    }

    public function superAdmin()
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'super_admin',
                'permissions' => json_encode(['*']),
            ];
        });
    }

    public function inactive()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'inactive',
            ];
        });
    }
}