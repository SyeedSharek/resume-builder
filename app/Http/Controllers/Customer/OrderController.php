<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
// use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get filter parameters
        $status   = $request->get('status');
        $type     = $request->get('type');
        $dateFrom = $request->get('date_from');
        $dateTo   = $request->get('date_to');
        $search   = $request->get('search');
        $sort     = $request->get('sort', 'latest');

        // Build query
        $query = Order::with(['items.course', 'items.subscription', 'payment'])
            ->where('user_id', $user->id);

        // Apply filters
        if ($status) {
            $query->where('status', $status);
        }

        if ($type) {
            $query->whereHas('items', function ($q) use ($type) {
                if ($type === 'course') {
                    $q->whereNotNull('course_id');
                } elseif ($type === 'subscription') {
                    $q->whereNotNull('subscription_id');
                }
            });
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('items.course', function ($subQ) use ($search) {
                        $subQ->where('title', 'like', "%{$search}%");
                    });
            });
        }

        // Apply sorting
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'amount_high':
                $query->orderBy('total', 'desc');
                break;
            case 'amount_low':
                $query->orderBy('total', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $orders = $query->paginate(12);

        // Get statistics
        $totalOrders     = Order::where('user_id', $user->id)->count();
        $completedOrders = Order::where('user_id', $user->id)->where('status', 'completed')->count();
        $pendingOrders   = Order::where('user_id', $user->id)->where('status', 'pending')->count();
        $totalSpent      = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('total');

        // Get recent activity
        $recentOrders = Order::with(['items.course', 'items.subscription'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('frontend.customer.orders.index', compact(
            'orders',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'totalSpent',
            'recentOrders'
        ));
    }

    public function show($id)
    {
        $user = Auth::user();

        $order = Order::with([
            'items.course.instructor',
            'items.subscription',
            'payment',
            'user',
        ])->where('user_id', $user->id)
            ->findOrFail($id);

        return view('frontend.customer.orders.show', compact('order'));
    }

    public function invoice($id)
    {
        $user = Auth::user();

        $order = Order::with([
            'items.course',
            'items.subscription',
            'payment',
            'user',
        ])->where('user_id', $user->id)
            ->findOrFail($id);

        if ($order->status !== 'completed') {
            return redirect()->route('customer.orders.show', $id)
                ->with('error', 'Invoice is only available for completed orders.');
        }

        return view('frontend.customer.orders.invoice', compact('order'));
    }

    public function downloadInvoice($id)
    {
        $user = Auth::user();

        $order = Order::with([
            'items.course',
            'items.subscription',
            'payment',
            'user',
        ])->where('user_id', $user->id)
            ->findOrFail($id);

        if ($order->status !== 'completed') {
            return redirect()->route('customer.orders.show', $id)
                ->with('error', 'Invoice is only available for completed orders.');
        }

        // Generate HTML invoice and return as downloadable HTML file
        $html = view('frontend.customer.orders.invoice-pdf', compact('order'))->render();
        
        $filename = 'invoice-' . $order->order_number . '.html';
        
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function reorder($id)
    {
        $user = Auth::user();

        $order = Order::with('items.course', 'items.subscription')
            ->where('user_id', $user->id)
            ->findOrFail($id);

        // Add items to cart or redirect to checkout
        $cartItems = [];
        foreach ($order->items as $item) {
            if ($item->course_id) {
                $cartItems[] = [
                    'type'  => 'course',
                    'id'    => $item->course_id,
                    'price' => $item->price,
                ];
            } elseif ($item->subscription_id) {
                $cartItems[] = [
                    'type'  => 'subscription',
                    'id'    => $item->subscription_id,
                    'price' => $item->price,
                ];
            }
        }

        // Store in session for checkout
        session(['reorder_items' => $cartItems]);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Items added to cart successfully!',
            'redirect' => route('checkout.index'),
        ]);
    }

    public function cancel($id)
    {
        $user = Auth::user();

        $order = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $order->update([
            'status'              => 'cancelled',
            'cancelled_at'        => now(),
            'cancellation_reason' => 'Cancelled by customer',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Order cancelled successfully!',
        ]);
    }

    public function search(Request $request)
    {
        $user  = Auth::user();
        $query = $request->get('q');

        if (! $query) {
            return response()->json([]);
        }

        $orders = Order::with('items.course')
            ->where('user_id', $user->id)
            ->where(function ($q) use ($query) {
                $q->where('order_number', 'like', "%{$query}%")
                    ->orWhereHas('items.course', function ($subQ) use ($query) {
                        $subQ->where('title', 'like', "%{$query}%");
                    });
            })
            ->limit(5)
            ->get();

        $results = [];
        foreach ($orders as $order) {
            $results[] = [
                'type'     => 'order',
                'title'    => 'Order #' . $order->order_number,
                'subtitle' => $order->created_at->format('M d, Y') . ' • $' . number_format($order->total, 2),
                'url'      => route('customer.orders.show', $order->id),
            ];
        }

        return response()->json($results);
    }
}
