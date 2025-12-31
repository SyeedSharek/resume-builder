<?php

namespace Database\Factories;

use App\Models\Bookmark;
use App\Models\User;
use App\Models\JobListing; // Example of a bookmarkable model
use Illuminate\Database\Eloquent\Factories\Factory;

class BookmarkFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Bookmark::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $bookmarkable = $this->faker->randomElement([
            JobListing::class,
            // Add other bookmarkable models here
        ]);

        return [
            'user_id' => User::factory(),
            'bookmarkable_type' => $bookmarkable,
            'bookmarkable_id' => $bookmarkable::factory(),
        ];
    }
}
