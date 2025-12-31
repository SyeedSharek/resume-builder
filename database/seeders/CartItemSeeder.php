<?php

namespace Database\Seeders;

use App\Models\CartItem;
use App\Models\Cart;
use App\Models\Course;
use Illuminate\Database\Seeder;

class CartItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are carts and courses to link to
        $cart = Cart::first() ?? Cart::factory()->create();
        $course = Course::first() ?? Course::factory()->create();

        CartItem::factory()->count(5)->create([
            'cart_id' => $cart->id,
            'course_id' => $course->id,
        ]);
    }
}