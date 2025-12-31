<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CertificateFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Certificate::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            // default order (seeders should set incremental order when needed)
            'order' => 1,
            'user_id' => User::factory(),
            'name' => $this->faker->sentence(4),
            'issuing_organization' => $this->faker->company,
            'issue_date' => $this->faker->date(),
            'expiration_date' => $this->faker->optional()->date(),
            'credential_id' => $this->faker->uuid,
            'description' => $this->faker->paragraph,
            'credential_url' => $this->faker->optional()->url,
        ];
    }
}
