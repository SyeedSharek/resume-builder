<?php

namespace App\Http\Controllers\Vendor;

use Illuminate\Http\Request;
use App\Models\JobApplication;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ApplicationController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->companies()->first()?->id;

        $stats = [
            'total' => JobApplication::whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->count(),
            'pending' => JobApplication::whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'pending')->count(),
            'shortlisted' => JobApplication::whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'shortlisted')->count(),
            'hired' => JobApplication::whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'hired')->count()
        ];

        return view('backend.vendor.applications.index', compact('stats'));
    }

    public function data(Request $request)
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $applications = JobApplication::with(['user', 'jobListing'])
            ->whereHas('jobListing', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });

        // Apply filters
        if ($request->status) {
            $applications->where('status', $request->status);
        }
        if ($request->job_id) {
            $applications->where('job_id', $request->job_id);
        }
        if ($request->date_from) {
            $applications->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $applications->whereDate('created_at', '<=', $request->date_to);
        }

        return DataTables::of($applications)
            ->addIndexColumn()
            ->addColumn('candidate_name', function ($application) {
                $user = $application->user;
                return $user ? '<div><strong>' . $user->name . '</strong><br><small class="text-muted">' . $user->email . '</small></div>' : 'N/A';
            })
            ->addColumn('job_title', function ($application) {
                return $application->jobListing->title ?? 'N/A';
            })
            ->addColumn('status_badge', function ($application) {
                $colors = ['pending' => 'warning', 'reviewed' => 'info', 'shortlisted' => 'success', 'rejected' => 'danger'];
                return '<span class="badge bg-' . ($colors[$application->status] ?? 'secondary') . '">' . ucfirst($application->status) . '</span>';
            })
            ->addColumn('applied_date', function ($application) {
                return $application->created_at->format('M d, Y');
            })
            ->addColumn('action', function ($application) {
                $actions = '<div class="btn-group" role="group">';
                $actions .= '<a href="' . route('vendor.applications.show', $application->id) . '" class="btn btn-sm btn-outline-primary" title="View Details"><i class="bi bi-eye"></i></a>';

                if ($application->status !== 'shortlisted') {
                    $actions .= '<button class="btn btn-sm btn-outline-success" onclick="updateStatus(' . $application->id . ', \'shortlisted\')" title="Shortlist"><i class="bi bi-check-circle"></i></button>';
                }
                if ($application->status !== 'rejected') {
                    $actions .= '<button class="btn btn-sm btn-outline-danger" onclick="updateStatus(' . $application->id . ', \'rejected\')" title="Reject"><i class="bi bi-x-circle"></i></button>';
                }
                if ($application->status === 'shortlisted') {
                    $actions .= '<button class="btn btn-sm btn-outline-info" onclick="updateStatus(' . $application->id . ', \'hired\')" title="Hire"><i class="bi bi-person-check"></i></button>';
                }

                $actions .= '</div>';
                return $actions;
            })
            ->rawColumns(['candidate_name', 'status_badge', 'action'])
            ->make(true);
    }

    public function show(JobApplication $application)
    {

        $application->load([
            'user.profile',
            'jobListing.company',
            'resume',
            'coverLetter',
            'interviews'
        ]);

        return view('backend.vendor.applications.show', compact('application'));
    }

    public function update(Request $request, JobApplication $application)
    {
        $application->update(['status' => $request->status]);
        return response()->json(['success' => true, 'message' => 'Application status updated!']);
    }

    // public function scheduleInterview(Request $request, JobApplication $application)
    // {


    //     $request->validate([
    //         'interview_date' => 'required|date|after:now',
    //         'interview_time' => 'required',
    //         'interview_type' => 'required|in:phone,video,in-person',
    //         'notes' => 'nullable|string|max:500'
    //     ]);

    //     $interviewDateTime = $request->interview_date . ' ' . $request->interview_time;
    //     $location = $request->interview_type === 'in-person' ? 'Office Location' : ucfirst($request->interview_type) . ' Interview';

    //     $application->interviews()->create([
    //         'scheduled_at' => $interviewDateTime,
    //         'location' => $location,
    //         'notes' => $request->notes
    //     ]);
    //     $application->update([
    //         'status' => 'interview'
    //     ]);


    //     return response()->json(['success' => true, 'message' => 'Interview scheduled successfully!']);
    // }



    public function scheduleInterview(Request $request, JobApplication $application)
    {
        $request->validate([
            'interview_date' => 'required|date|after:now',
            'interview_time' => 'required',
            'interview_type' => 'required|in:phone,video,in-person',
            'notes'          => 'nullable|string|max:500'
        ]);

        // Combine date and time
        $interviewDateTime = $request->interview_date . ' ' . $request->interview_time;

        // Decide location
        $location = $request->interview_type === 'in-person'
            ? 'Office Location'
            : ucfirst($request->interview_type) . ' Interview';

        // Create or update interview for this application
        $application->interviews()->updateOrCreate(
            ['job_application_id' => $application->id], // condition
            [
                'scheduled_at'      => $interviewDateTime,
                'location'          => $location,
                'notes'             => $request->notes,
                'meeting_link'      => $request->meeting_link ?? null,
                'meeting_platform'  => $request->meeting_platform ?? null,
            ]
        );

        // Update job application status
        $application->update([
            'status' => 'interview'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Interview scheduled successfully!'
        ]);
    }








    public function sendMessage(Request $request, JobApplication $application)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000'
        ]);

        // Create message record (assuming you have a messages table)
        // For now, we'll just return success
        // You can implement actual messaging system later

        return response()->json(['success' => true, 'message' => 'Message sent successfully!']);
    }




    // public function downloadResume(JobApplication $application)
    // {
    //     // Check if the resume exists
    //     if (!$application->resume) {
    //         return redirect()->back()->with('error', 'Resume not found.');
    //     }

    //     // Assuming you store resumes as files in 'storage/app/resumes/'
    //     $resumePath = $application->resume->file_path ?? null; // Adjust column name

    //     if (!$resumePath || !Storage::exists($resumePath)) {
    //         return redirect()->back()->with('error', 'Resume file not found.');
    //     }

    //     // Return file as download
    //     return Storage::download($resumePath, $application->resume->title . '.pdf');
    // }




    public function downloadResume(JobApplication $application)
    {
        // 1️⃣ Check if the resume exists in the database
        $resume = $application->resume;
        if (!$resume) {
            return redirect()->back()->with('error', 'Resume not found.');
        }

        // 2️⃣ Get the file path (adjust column name if needed)
        $filePath = $resume->file_path ?? null; // Example: resumes/1759127116_Syeed Hasin Sharek - Resume Preview _ talent-Hub.pdf
        if (!$filePath) {
            return redirect()->back()->with('error', 'Resume file path not set.');
        }

        // 3️⃣ Check if file exists in storage (assuming 'public' disk)
        if (!Storage::disk('public')->exists($filePath)) {
            return redirect()->back()->with('error', 'Resume file does not exist.');
        }

        // 4️⃣ Return file as download response with the resume title
        $fileName = $resume->title . '.' . pathinfo($filePath, PATHINFO_EXTENSION); // preserve extension
        return Storage::disk('public')->download($filePath, $fileName);
    }
}
