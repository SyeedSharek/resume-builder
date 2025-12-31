<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Get filter parameters
        $status = $request->get('status');
        $search = $request->get('search');
        $sort = $request->get('sort', 'latest');
        
        // Build query with relationships
        $query = JobApplication::with(['jobListing.company', 'resume', 'coverLetter'])
            ->where('user_id', $user->id);
            
        // Apply filters
        if ($status) {
            $query->where('status', $status);
        }
        
        if ($search) {
            $query->whereHas('jobListing', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('company', function($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        // Apply sorting
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'company':
                $query->join('job_listings', 'job_applications.job_id', '=', 'job_listings.id')
                      ->join('companies', 'job_listings.company_id', '=', 'companies.id')
                      ->orderBy('companies.name', 'asc')
                      ->select('job_applications.*');
                break;
            case 'status':
                $query->orderBy('status', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $applications = $query->paginate(12);
        
        // Get statistics
        $totalApplications = JobApplication::where('user_id', $user->id)->count();
        $pendingApplications = JobApplication::where('user_id', $user->id)->where('status', 'pending')->count();
        $interviewApplications = JobApplication::where('user_id', $user->id)->where('status', 'interview')->count();
        $rejectedApplications = JobApplication::where('user_id', $user->id)->where('status', 'rejected')->count();
        $acceptedApplications = JobApplication::where('user_id', $user->id)->where('status', 'accepted')->count();
        $withdrawnApplications = JobApplication::where('user_id', $user->id)->where('status', 'withdrawn')->count();
        
        return view('frontend.customer.applications.index', compact(
            'applications',
            'totalApplications',
            'pendingApplications', 
            'interviewApplications',
            'rejectedApplications',
            'acceptedApplications',
            'withdrawnApplications'
        ));
    }

    public function show($id)
    {
        $user = Auth::user();

        $application = JobApplication::with(['jobListing.company', 'resume', 'coverLetter', 'interviews'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('frontend.customer.applications.show', compact('application'));
    }

    public function search(Request $request)
    {
        $user = Auth::user();
        $query = $request->get('q', '');
        
        $applications = JobApplication::with(['jobListing.company'])
            ->where('user_id', $user->id)
            ->whereHas('jobListing', function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhereHas('company', function($cq) use ($query) {
                      $cq->where('name', 'like', "%{$query}%");
                  });
            })
            ->limit(10)
            ->get()
            ->map(function($app) {
                return [
                    'id' => $app->id,
                    'job_title' => $app->jobListing->title ?? 'N/A',
                    'company_name' => $app->jobListing->company->name ?? 'N/A',
                    'status' => $app->status,
                    'applied_date' => $app->created_at->format('M d, Y')
                ];
            });
            
        return response()->json($applications);
    }

    public function filter(Request $request)
    {
        $user = Auth::user();
        
        $query = JobApplication::with(['jobListing.company'])
            ->where('user_id', $user->id);
            
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $applications = $query->orderBy('created_at', 'desc')
            ->paginate(12)
            ->appends($request->all());
            
        return response()->json([
            'html' => view('frontend.customer.applications.partials.applications-grid', compact('applications'))->render(),
            'pagination' => $applications->links()->render()
        ]);
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        
        $applications = JobApplication::with(['jobListing.company'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        $data = $applications->map(function($app) {
            return [
                'Job Title' => $app->jobListing->title ?? 'N/A',
                'Company' => $app->jobListing->company->name ?? 'N/A',
                'Status' => ucfirst($app->status),
                'Applied Date' => $app->created_at->format('Y-m-d'),
                'Email' => $app->email,
                'Phone' => $app->phone
            ];
        });
        
        return response()->json([
            'data' => $data,
            'filename' => 'job_applications_' . date('Y-m-d') . '.json'
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $user = Auth::user();

        $application = JobApplication::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $application->update([
            'status' => 'withdrawn',
            'updated_at' => now()
        ]);

        if ($application->jobListing) {
            try {
                $application->jobListing->decrement('applications_count');
            } catch (\Throwable $e) {
                // Log error if needed
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Application withdrawn successfully.']);
        }

        return redirect()->route('customer.applications.index')->with('success', 'Application withdrawn successfully.');
    }
}