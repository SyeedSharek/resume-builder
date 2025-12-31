<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function checkout($courseId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);

        // Check if already enrolled
        if ($user->enrollments()->where('course_id', $course->id)->exists()) {
            return redirect()->route('customer.learning.study', $course->id)
                ->with('info', 'You are already enrolled in this course.');
        }

        $course->load(['instructor', 'courseCategory']);

        return view('frontend.customer.purchase.checkout', compact('course'));
    }

    public function process(Request $request, $courseId)
    {
        try {
            $request->validate([
                'payment_method' => 'required|in:card,paypal',
            ]);

            $user = Auth::user();
            $course = Course::findOrFail($courseId);

        // Check if already enrolled
        if ($user->enrollments()->where('course_id', $course->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'You are already enrolled in this course.'
            ]);
        }

        DB::beginTransaction();

        try {
            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => $course->discount_price ?? $course->price,
                'tax_amount' => 0,
                'discount_amount' => $course->discount_price ? ($course->price - $course->discount_price) : 0,
                'status' => 'completed', // Simplified - in real app would be pending until payment
            ]);

            // Create order item
            OrderItem::create([
                'order_id' => $order->id,
                'course_id' => $course->id,
                'quantity' => 1,
                'price' => $course->discount_price ?? $course->price,
                'total' => $course->discount_price ?? $course->price,
            ]);

            // Create payment record
            Payment::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'amount' => $course->discount_price ?? $course->price,
                'payment_method' => $request->payment_method,
                'status' => 'completed',
                'transaction_id' => 'TXN-' . strtoupper(uniqid()),
            ]);

            // Create enrollment
            Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'status' => 'active',
                'enrolled_at' => now(),
                'progress_percentage' => 0,
            ]);

            // Update course enrollment count
            $course->increment('enrollments');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Course purchased successfully!',
                'redirect' => route('customer.purchase.success', $order->id)
            ]);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Purchase failed. Please try again.',
                'error' => $e->getMessage()
            ]);
        }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase failed: ' . $e->getMessage()
            ]);
        }
    }

    public function success($orderId)
    {
        $user = Auth::user();
        $order = Order::findOrFail($orderId);

        if ($order->user_id !== $user->id) {
            abort(404);
        }

        $order->load(['items.course']);

        return view('frontend.customer.purchase.success', compact('order'));
    }


}
