<?php

namespace Database\Factories;

use App\Models\Download;
use App\Models\User; // Example of a downloadable model
use App\Models\Resume; // Example of a downloadable model
use Illuminate\Database\Eloquent\Factories\Factory;

class DownloadFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Download::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $downloadable = $this->faker->randomElement([
            Resume::class,
            // Add other downloadable models here
        ]);

        return [
            'user_id' => User::factory(),
            'downloadable_type' => $downloadable,
            'downloadable_id' => $downloadable::factory(),
        ];
    }
}
