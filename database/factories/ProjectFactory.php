<?php
namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Project::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $title = $this->faker->sentence;

        return [
            'user_id'      => User::factory(),
            'title'        => $title,
            'slug'         => Str::slug($title),
            'description'  => $this->faker->paragraph,
            'role'         => $this->faker->jobTitle,
            'technologies' => $this->faker->words(5),
            'start_date'   => $this->faker->dateTimeThisDecade,
            'end_date'     => $this->faker->dateTimeThisDecade,
            'status'       => $this->faker->randomElement(['planned', 'in_progress', 'completed', 'on_hold', 'cancelled']),
            'link'         => $this->faker->url,
            'cover_image'  => $this->faker->imageUrl,
            'is_public'    => $this->faker->boolean,
        ];
    }
}
