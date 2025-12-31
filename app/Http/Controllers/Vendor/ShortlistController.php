<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ShortlistController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->companies()->first()?->id;
        
        $stats = [
            'total' => JobApplication::whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'shortlisted')->count(),
            'interviewed' => JobApplication::whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'shortlisted')->whereHas('interviews')->count(),
            'pending_interview' => JobApplication::whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'shortlisted')->whereDoesntHave('interviews')->count(),
            'hired' => JobApplication::whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'hired')->count()
        ];
        
        return view('backend.vendor.shortlist.index', compact('stats'));
    }

    public function data(Request $request)
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $shortlisted = JobApplication::with(['user.profile', 'jobListing', 'interviews'])
            ->whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))
            ->where('status', 'shortlisted')
            ->latest('updated_at');

        // Apply filters
        if ($request->job_id) {
            $shortlisted->where('job_id', $request->job_id);
        }
        if ($request->interview_status) {
            if ($request->interview_status === 'interviewed') {
                $shortlisted->whereHas('interviews');
            } elseif ($request->interview_status === 'pending') {
                $shortlisted->whereDoesntHave('interviews');
            }
        }
        if ($request->date_from) {
            $shortlisted->whereDate('updated_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $shortlisted->whereDate('updated_at', '<=', $request->date_to);
        }

        return DataTables::of($shortlisted)
            ->addIndexColumn()
            ->addColumn('candidate_info', function ($application) {
                $user = $application->user;
                return '<div><strong>' . $user->name . '</strong><br><small class="text-muted">' . $user->email . '</small></div>';
            })
            ->addColumn('job_title', function ($application) {
                return $application->jobListing->title ?? 'N/A';
            })
            ->addColumn('shortlisted_date', function ($application) {
                return $application->updated_at->format('M d, Y');
            })
            ->addColumn('interview_status', function ($application) {
                if ($application->interviews->count() > 0) {
                    return '<span class="badge bg-success">Interviewed</span>';
                }
                return '<span class="badge bg-warning">Pending Interview</span>';
            })
            ->addColumn('experience', function ($application) {
                return $application->user->profile?->experience_years ? $application->user->profile->experience_years . ' years' : 'N/A';
            })
            ->addColumn('action', function ($application) {
                $actions = '<div class="btn-group" role="group">';
                $actions .= '<a href="' . route('vendor.candidates.show', $application->user->id) . '" class="btn btn-sm btn-outline-primary" title="View Profile"><i class="bi bi-eye"></i></a>';
                $actions .= '<button class="btn btn-sm btn-outline-success" onclick="scheduleInterview(' . $application->id . ')" title="Schedule Interview"><i class="bi bi-calendar-event"></i></button>';
                $actions .= '<button class="btn btn-sm btn-outline-info" onclick="hireCandidate(' . $application->id . ')" title="Hire"><i class="bi bi-person-check"></i></button>';
                $actions .= '<button class="btn btn-sm btn-outline-danger" onclick="removeFromShortlist(' . $application->id . ')" title="Remove"><i class="bi bi-x-circle"></i></button>';
                $actions .= '</div>';
                return $actions;
            })
            ->rawColumns(['candidate_info', 'interview_status', 'action'])
            ->make(true);
    }

    public function hire($id)
    {
        $application = JobApplication::findOrFail($id);
        $application->update(['status' => 'hired']);
        return response()->json(['success' => true, 'message' => 'Candidate hired successfully!']);
    }

    public function remove($id)
    {
        $application = JobApplication::findOrFail($id);
        $application->update(['status' => 'reviewed']);
        return response()->json(['success' => true, 'message' => 'Candidate removed from shortlist!']);
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:hire,remove,schedule_interview',
            'applications' => 'required|array',
            'applications.*' => 'exists:job_applications,id'
        ]);

        $count = 0;
        foreach ($request->applications as $id) {
            $application = JobApplication::find($id);
            if ($application && $application->status === 'shortlisted') {
                if ($request->action === 'hire') {
                    $application->update(['status' => 'hired']);
                } elseif ($request->action === 'remove') {
                    $application->update(['status' => 'reviewed']);
                }
                $count++;
            }
        }

        $message = match($request->action) {
            'hire' => "$count candidates hired successfully!",
            'remove' => "$count candidates removed from shortlist!",
            default => "Action completed for $count candidates!"
        };

        return response()->json(['success' => true, 'message' => $message]);
    }
}