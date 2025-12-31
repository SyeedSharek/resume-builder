<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Mail;

class InterviewController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->companies()->first()?->id;

        $stats = [
            'total' => Interview::whereHas('jobApplication.jobListing', fn($q) => $q->where('company_id', $companyId))->count(),
            'scheduled' => Interview::whereHas('jobApplication.jobListing', fn($q) => $q->where('company_id', $companyId))->where('scheduled_at', '>', now())->count(),
            'today' => Interview::whereHas('jobApplication.jobListing', fn($q) => $q->where('company_id', $companyId))->whereDate('scheduled_at', today())->count(),
            'completed' => Interview::whereHas('jobApplication.jobListing', fn($q) => $q->where('company_id', $companyId))->where('scheduled_at', '<', now())->count()
        ];

        return view('backend.vendor.interviews.index', compact('stats'));
    }

    public function data(Request $request)
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $interviews = Interview::with(['jobApplication.user', 'jobApplication.jobListing'])
            ->whereHas('jobApplication.jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });

        // Apply filters
        if ($request->status) {
            if ($request->status === 'upcoming') {
                $interviews->where('scheduled_at', '>', now());
            } elseif ($request->status === 'past') {
                $interviews->where('scheduled_at', '<', now());
            } elseif ($request->status === 'today') {
                $interviews->whereDate('scheduled_at', today());
            }
        }
        if ($request->job_id) {
            $interviews->whereHas('jobApplication', fn($q) => $q->where('job_id', $request->job_id));
        }
        if ($request->date_from) {
            $interviews->whereDate('scheduled_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $interviews->whereDate('scheduled_at', '<=', $request->date_to);
        }

        return DataTables::of($interviews)
            ->addIndexColumn()
            ->addColumn('candidate_name', function ($interview) {
                $user = $interview->jobApplication->user;
                return $user ? '<div><strong>' . $user->name . '</strong><br><small class="text-muted">' . $user->email . '</small></div>' : 'N/A';
            })
            ->addColumn('job_title', function ($interview) {
                return $interview->jobApplication->jobListing->title ?? 'N/A';
            })
            ->addColumn('interview_date', function ($interview) {
                return $interview->scheduled_at ? $interview->scheduled_at->format('M d, Y H:i') : 'Not scheduled';
            })
            ->addColumn('status_badge', function ($interview) {
                $now = now();
                $scheduledAt = $interview->scheduled_at;

                if ($scheduledAt->isToday()) {
                    $status = 'Today';
                    $color = 'warning';
                } elseif ($scheduledAt->isFuture()) {
                    $status = 'Upcoming';
                    $color = 'info';
                } else {
                    $status = 'Past';
                    $color = 'secondary';
                }

                return '<span class="badge bg-' . $color . '">' . $status . '</span>';
            })
            ->addColumn('action', function ($interview) {
                $actions = '<div class="btn-group" role="group">';
                $actions .= '<a href="' . route('vendor.interviews.show', $interview->id) . '" class="btn btn-sm btn-outline-primary" title="View Details"><i class="bi bi-eye"></i></a>';

                if ($interview->scheduled_at->isFuture()) {
                    $actions .= '<button class="btn btn-sm btn-outline-warning" onclick="rescheduleInterview(' . $interview->id . ')" title="Reschedule"><i class="bi bi-calendar-event"></i></button>';
                }

                $actions .= '<a href="' . route('vendor.interviews.edit', $interview->id) . '" class="btn btn-sm btn-outline-success" title="Edit"><i class="bi bi-pencil"></i></a>';
                $actions .= '<button class="btn btn-sm btn-outline-danger" onclick="deleteInterview(' . $interview->id . ')" title="Cancel"><i class="bi bi-x-circle"></i></button>';
                $actions .= '</div>';
                return $actions;
            })
            ->rawColumns(['candidate_name', 'status_badge', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('backend.vendor.interviews.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'job_application_id' => 'required|exists:job_applications,id',
            'scheduled_at' => 'required|date|after:now',
            'location' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500'
        ]);

        Interview::create($request->all());
        JobApplication::where('id', $request->job_application_id)->update(['status' => 'interview']);
        return redirect()->route('vendor.interviews.index')->with('success', 'Interview scheduled successfully!');
    }

    public function show(Interview $interview)
    {
        return view('backend.vendor.interviews.show', compact('interview'));
    }

    public function edit(Interview $interview)
    {
        return view('backend.vendor.interviews.edit', compact('interview'));
    }

    public function update(Request $request, Interview $interview)
    {

        $request->validate([
            'scheduled_at' => 'required|date',

            'notes' => 'nullable|string|max:500'
        ]);

        $interview->update($request->only(['scheduled_at', 'location', 'notes']));
        return redirect()->route('vendor.interviews.index')->with('success', 'Interview updated successfully!');

    }

    public function destroy(Interview $interview)
    {
        $interview->delete();
        return response()->json(['success' => true, 'message' => 'Interview cancelled successfully!']);
    }

    public function reschedule(Request $request, Interview $interview)
    {

        $request->validate([
            'scheduled_at' => 'required|date|after:now',
            'notes' => 'nullable|string|max:500'
        ]);

        $interview->update([
            'scheduled_at' => $request->scheduled_at,
            'notes' => $request->notes
        ]);

        return response()->json(['success' => true, 'message' => 'Interview rescheduled successfully!']);
    }

    public function sendReminder(Interview $interview)
    {
        $candidate = $interview->jobApplication->user;
        $job = $interview->jobApplication->jobListing;
        $company = $job->company;

        // Email content
        $subject = "Interview Reminder - {$job->title} at {$company->name}";
        $message = $this->buildReminderMessage($interview, $candidate, $job, $company);

        // Send email (using Laravel's Mail facade)
        try {
            \Mail::raw($message, function ($mail) use ($candidate, $subject) {
                $mail->to($candidate->email, $candidate->name)
                     ->subject($subject);
            });

            return response()->json([
                'success' => true,
                'message' => 'Interview reminder sent successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send reminder. Please try again.'
            ], 500);
        }
    }

    private function buildReminderMessage($interview, $candidate, $job, $company)
    {
        $scheduledAt = $interview->scheduled_at;

        return "Dear {$candidate->name},\n\n" .
               "This is a friendly reminder about your upcoming interview:\n\n" .
               "Position: {$job->title}\n" .
               "Company: {$company->name}\n" .
               "Date: {$scheduledAt->format('l, F j, Y')}\n" .
               "Time: {$scheduledAt->format('g:i A')}\n" .
               "Location: {$interview->location}\n\n" .
               ($interview->notes ? "Additional Notes:\n{$interview->notes}\n\n" : "") .
               "Please make sure to arrive on time and bring any required documents.\n\n" .
               "If you need to reschedule or have any questions, please contact us immediately.\n\n" .
               "Best regards,\n" .
               "HR Team\n" .
               "{$company->name}";
    }

    public function generateMeetingLink(Request $request, Interview $interview)
    {
        $request->validate([
            'platform' => 'required|in:zoom,teams,meet,generic',
            'meeting_link' => 'required|url'
        ]);

        $interview->update([
            'meeting_platform' => $request->platform,
            'meeting_link' => $request->meeting_link
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Meeting link saved successfully!'
        ]);
    }

    public function saveChecklist(Request $request, Interview $interview)
    {
        $checklist = $request->input('checklist', []);

        // Convert to boolean values
        $booleanChecklist = [];
        foreach ($checklist as $key => $value) {
            $booleanChecklist[$key] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        $interview->update([
            'checklist' => $booleanChecklist
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Checklist saved successfully!'
        ]);
    }

    public function updateNotes(Request $request, Interview $interview)
    {

        $request->validate([
            'notes' => 'nullable|string|max:1000'
        ]);

        $interview->update([
            'notes' => $request->notes
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notes updated successfully!'
        ]);
    }
}
