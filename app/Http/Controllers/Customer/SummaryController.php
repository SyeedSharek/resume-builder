<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use App\Models\Summary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SummaryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $resume = Resume::where('user_id', $user->id)->first();

        // if (!$resume) {
        //     return redirect()->route('resumes.index')->with('error', 'Please create a resume first.');
        // }

        // শুধু একটি summary আনবো
        $summary = Summary::where('user_id', $user->id)
            ->where('resume_id', $resume->id)
            ->first();

        return view('frontend.customer.dashboard.summary.list', compact('summary'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please login first.',
            ], 401);
        }

        // ভ্যালিডেশন
        $validator = Validator::make($request->all(), [
            'summary' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // ওই ইউজারের resume বের করবো
        $resume = Resume::where('user_id', $user->id)->first();

        if (! $resume) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please create a resume first.',
            ], 404);
        }

        // 🔑 যদি summary আগে থাকে → update, না থাকলে → create
        Summary::updateOrCreate(
            ['resume_id' => $resume->id], // শর্ত
            [
                'user_id' => $user->id,
                'summary' => $request->summary,
            ]
        );

        return redirect()->route('customer.summaries.index')
            ->with('success', 'Summary saved successfully!');
    }

    public function update(Request $request, Summary $summary)
    {
        $user = Auth::user();

        if (! $user || $summary->user_id !== $user->id) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthorized access.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'summary' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $summary->update([
            'summary' => $request->summary,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Summary updated successfully.',
            'summary' => $summary,
        ], 200);
    }
}
