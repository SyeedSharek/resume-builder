<?php

namespace Database\Seeders;

use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Course;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are orders and courses to link to
        $order = Order::first() ?? Order::factory()->create();
        $course = Course::first() ?? Course::factory()->create();

        OrderItem::factory()->count(5)->create([
            'order_id' => $order->id,
            'course_id' => $course->id,
        ]);
    }
}