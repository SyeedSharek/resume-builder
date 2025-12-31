<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class CandidateController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->companies()->first()?->id;

        $stats = [
            'total' => User::whereHas('jobApplications.jobListing', fn($q) => $q->where('company_id', $companyId))->distinct()->count(),
            'applied' => User::whereHas('jobApplications.jobListing', fn($q) => $q->where('company_id', $companyId))->whereHas('jobApplications', fn($q) => $q->where('status', 'pending'))->distinct()->count(),
            'shortlisted' => User::whereHas('jobApplications.jobListing', fn($q) => $q->where('company_id', $companyId))->whereHas('jobApplications', fn($q) => $q->where('status', 'shortlisted'))->distinct()->count(),
            'hired' => User::whereHas('jobApplications.jobListing', fn($q) => $q->where('company_id', $companyId))->whereHas('jobApplications', fn($q) => $q->where('status', 'hired'))->distinct()->count()
        ];

        return view('backend.vendor.candidates.index', compact('stats'));
    }

    public function data(Request $request)
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $candidates = User::with(['profile', 'jobApplications.jobListing'])
            ->whereHas('jobApplications.jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });

        // Apply filters
        if ($request->status) {
            $candidates->whereHas('jobApplications', fn($q) => $q->where('status', $request->status));
        }
        if ($request->job_id) {
            $candidates->whereHas('jobApplications', fn($q) => $q->where('job_id', $request->job_id));
        }
        if ($request->experience) {
            $candidates->whereHas('profile', fn($q) => $q->where('experience_years', '>=', $request->experience));
        }
        if ($request->location) {
            $candidates->whereHas('profile', fn($q) => $q->where('location', 'like', '%' . $request->location . '%'));
        }

        return DataTables::of($candidates)
            ->addIndexColumn()
            ->addColumn('candidate_info', function ($candidate) {
                return '<div><strong>' . $candidate->name . '</strong><br><small class="text-muted">' . $candidate->email . '</small></div>';
            })
            ->addColumn('experience', function ($candidate) {
                return $candidate->profile?->experience_years ? $candidate->profile->experience_years . ' years' : 'N/A';
            })
            ->addColumn('location', function ($candidate) {
                return $candidate->profile?->location ?? 'N/A';
            })
            ->addColumn('applications_count', function ($candidate) use ($companyId) {
                return $candidate->jobApplications()->whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->count();
            })
            ->addColumn('latest_status', function ($candidate) use ($companyId) {
                $latestApp = $candidate->jobApplications()->whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->latest()->first();
                $colors = ['pending' => 'warning', 'reviewed' => 'info', 'shortlisted' => 'success', 'rejected' => 'danger', 'hired' => 'primary'];
                return $latestApp ? '<span class="badge bg-' . ($colors[$latestApp->status] ?? 'secondary') . '">' . ucfirst($latestApp->status) . '</span>' : 'N/A';
            })
            ->addColumn('action', function ($candidate) {
                return '<div class="btn-group" role="group">
                    <a href="' . route('vendor.candidates.show', $candidate->id) . '" class="btn btn-sm btn-outline-primary" title="View Profile"><i class="bi bi-eye"></i></a>
                    <button class="btn btn-sm btn-outline-success" onclick="shortlistCandidate(' . $candidate->id . ')" title="Shortlist"><i class="bi bi-star"></i></button>
                    <button class="btn btn-sm btn-outline-info" onclick="contactCandidate(' . $candidate->id . ')" title="Contact"><i class="bi bi-chat"></i></button>
                </div>';
            })
            ->rawColumns(['candidate_info', 'latest_status', 'action'])
            ->make(true);
    }




    public function show(User $candidate)
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $applications = $candidate->jobApplications()->with(['jobListing', 'interviews'])
            ->whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))
            ->latest()
            ->get();

        return view('backend.vendor.candidates.show', compact('candidate', 'applications'));
    }

    

     public function shortlist(User $candidate)
    {

        $companyId = auth()->user()->companies()->first()?->id;


        Log::info('Shortlisting candidate', [
            'candidate_id' => $candidate->id,
            'company_id' => $companyId
        ]);

        $applications = $candidate->jobApplications()
            ->whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))
            ->whereIn('status', ['interview'])
            ->get();

        Log::info('Found applications', ['count' => $applications->count()]);

        $updated = 0;
        foreach ($applications as $application) {
            $application->update(['status' => 'shortlisted']);
            $updated++;
        }

        if ($updated > 0) {
            return response()->json(['success' => true, 'message' => "Candidate shortlisted successfully! ($updated applications updated)"]);
        } else {
            return response()->json(['success' => false, 'message' => 'No eligible applications found to shortlist.']);
        }
    }

    public function reject(User $candidate)
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $candidate->jobApplications()
            ->whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))
            ->whereIn('status', ['pending', 'reviewed'])
            ->update(['status' => 'rejected']);

        return response()->json(['success' => true, 'message' => 'Candidate rejected successfully!']);
    }

    public function sendMessage(Request $request, User $candidate)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000'
        ]);

        // Send email to candidate
        try {
            \Mail::raw($request->message, function ($mail) use ($candidate, $request) {
                $mail->to($candidate->email, $candidate->name)
                     ->subject($request->subject);
            });

            return response()->json(['success' => true, 'message' => 'Message sent successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to send message.'], 500);
        }
    }

    public function downloadResume(User $candidate)
    {
        $resume = $candidate->resumes()->latest()->first();
        if (!$resume) {
            return response()->json(['success' => false, 'message' => 'Resume not found.'], 404);
        }

        return response()->json(['success' => true, 'message' => 'Resume download started!']);
    }
}
