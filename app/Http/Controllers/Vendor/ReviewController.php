<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class ReviewController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->companies()->first()?->id;
        
        $stats = [
            'total' => Review::where('company_id', $companyId)->count(),
            'positive' => Review::where('company_id', $companyId)->where('rating', '>=', 4)->count(),
            'neutral' => Review::where('company_id', $companyId)->where('rating', 3)->count(),
            'negative' => Review::where('company_id', $companyId)->where('rating', '<=', 2)->count()
        ];
        
        $avgRating = Review::where('company_id', $companyId)->avg('rating') ?? 0;
        
        return view('backend.vendor.reviews.index', compact('stats', 'avgRating'));
    }

    public function data(Request $request)
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $reviews = Review::with(['user'])
            ->where('company_id', $companyId);

        // Apply filters
        if ($request->rating) {
            $reviews->where('rating', $request->rating);
        }
        if ($request->status) {
            $reviews->where('status', $request->status);
        }
        if ($request->date_from) {
            $reviews->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $reviews->whereDate('created_at', '<=', $request->date_to);
        }

        return DataTables::of($reviews)
            ->addIndexColumn()
            ->addColumn('reviewer_info', function ($review) {
                return '<div><strong>' . ($review->user->name ?? 'Anonymous') . '</strong><br><small class="text-muted">' . ($review->user->email ?? 'N/A') . '</small></div>';
            })
            ->addColumn('rating_stars', function ($review) {
                $stars = '';
                for ($i = 1; $i <= 5; $i++) {
                    $stars .= $i <= $review->rating ? '<i class="bi bi-star-fill text-warning"></i>' : '<i class="bi bi-star text-muted"></i>';
                }
                return $stars . ' <span class="ms-2">(' . $review->rating . '/5)</span>';
            })
            ->addColumn('review_text', function ($review) {
                return '<div class="review-text">' . Str::limit($review->review, 100) . '</div>';
            })
            ->addColumn('review_date', function ($review) {
                return $review->created_at->format('M d, Y');
            })
            ->addColumn('status_badge', function ($review) {
                $colors = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'];
                return '<span class="badge bg-' . ($colors[$review->status] ?? 'secondary') . '">' . ucfirst($review->status) . '</span>';
            })
            ->addColumn('action', function ($review) {
                $actions = '<div class="btn-group" role="group">';
                $actions .= '<a href="' . route('vendor.reviews.show', $review->id) . '" class="btn btn-sm btn-outline-primary" title="View"><i class="bi bi-eye"></i></a>';
                if ($review->status === 'pending') {
                    $actions .= '<button class="btn btn-sm btn-outline-success" onclick="approveReview(' . $review->id . ')" title="Approve"><i class="bi bi-check"></i></button>';
                    $actions .= '<button class="btn btn-sm btn-outline-danger" onclick="rejectReview(' . $review->id . ')" title="Reject"><i class="bi bi-x"></i></button>';
                }
                $actions .= '</div>';
                return $actions;
            })
            ->rawColumns(['reviewer_info', 'rating_stars', 'review_text', 'status_badge', 'action'])
            ->make(true);
    }

    public function show(Review $review)
    {
        return view('backend.vendor.reviews.show', compact('review'));
    }

    public function approve(Review $review)
    {
        $review->update(['status' => 'approved']);
        return response()->json(['success' => true, 'message' => 'Review approved successfully!']);
    }

    public function reject(Review $review)
    {
        $review->update(['status' => 'rejected']);
        return response()->json(['success' => true, 'message' => 'Review rejected successfully!']);
    }
}