<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\User;
use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConversationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Conversation::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_one_id' => User::factory(),
            'user_two_id' => User::factory(),
            'last_message_id' => Message::factory(),
        ];
    }
}
