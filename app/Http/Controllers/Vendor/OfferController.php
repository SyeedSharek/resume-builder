<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OfferController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->companies()->first()?->id;
        
        $stats = [
            'total' => Offer::whereHas('jobApplication.jobListing', fn($q) => $q->where('company_id', $companyId))->count(),
            'pending' => Offer::whereHas('jobApplication.jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'pending')->count(),
            'accepted' => Offer::whereHas('jobApplication.jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'accepted')->count(),
            'rejected' => Offer::whereHas('jobApplication.jobListing', fn($q) => $q->where('company_id', $companyId))->where('status', 'rejected')->count()
        ];
        
        return view('backend.vendor.offers.index', compact('stats'));
    }

    public function data(Request $request)
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $offers = Offer::with(['jobApplication.user.profile', 'jobApplication.jobListing'])
            ->whereHas('jobApplication.jobListing', fn($q) => $q->where('company_id', $companyId));

        // Apply filters
        if ($request->status) {
            $offers->where('status', $request->status);
        }
        if ($request->job_id) {
            $offers->whereHas('jobApplication', fn($q) => $q->where('job_id', $request->job_id));
        }
        if ($request->date_from) {
            $offers->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $offers->whereDate('created_at', '<=', $request->date_to);
        }

        return DataTables::of($offers)
            ->addIndexColumn()
            ->addColumn('candidate_info', function ($offer) {
                $user = $offer->jobApplication->user;
                return '<div><strong>' . $user->name . '</strong><br><small class="text-muted">' . $user->email . '</small></div>';
            })
            ->addColumn('job_title', function ($offer) {
                return $offer->jobApplication->jobListing->title ?? 'N/A';
            })
            ->addColumn('salary_offer', function ($offer) {
                return $offer->salary ? '$' . number_format($offer->salary) : 'N/A';
            })
            ->addColumn('offer_date', function ($offer) {
                return $offer->created_at->format('M d, Y');
            })
            ->addColumn('status_badge', function ($offer) {
                $colors = ['pending' => 'warning', 'accepted' => 'success', 'rejected' => 'danger', 'withdrawn' => 'secondary'];
                return '<span class="badge bg-' . ($colors[$offer->status] ?? 'secondary') . '">' . ucfirst($offer->status) . '</span>';
            })
            ->addColumn('action', function ($offer) {
                $actions = '<div class="btn-group" role="group">';
                $actions .= '<a href="' . route('vendor.offers.show', $offer->id) . '" class="btn btn-sm btn-outline-primary" title="View Details"><i class="bi bi-eye"></i></a>';
                $actions .= '<a href="' . route('vendor.offers.edit', $offer->id) . '" class="btn btn-sm btn-outline-success" title="Edit"><i class="bi bi-pencil"></i></a>';
                if ($offer->status === 'pending') {
                    $actions .= '<button class="btn btn-sm btn-outline-danger" onclick="withdrawOffer(' . $offer->id . ')" title="Withdraw"><i class="bi bi-x-circle"></i></button>';
                }
                $actions .= '</div>';
                return $actions;
            })
            ->rawColumns(['candidate_info', 'status_badge', 'action'])
            ->make(true);
    }

    public function create()
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $applications = JobApplication::with(['user', 'jobListing'])
            ->whereHas('jobListing', fn($q) => $q->where('company_id', $companyId))
            ->where('status', 'shortlisted')
            ->get();
            
        return view('backend.vendor.offers.create', compact('applications'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'job_application_id' => 'required|exists:job_applications,id',
            'salary' => 'required|integer|min:0',
            'start_date' => 'required|date|after:today',
            'expiry_date' => 'required|date|after:today',
            'benefits' => 'nullable|string|max:1000',
            'terms' => 'nullable|string|max:2000',
            'notes' => 'nullable|string|max:1000'
        ]);

        $offer = Offer::create($request->all());
        
        $offer->activities()->create([
            'action' => 'created',
            'description' => 'Job offer was created',
            'metadata' => ['created_by' => auth()->id()]
        ]);
        
        return redirect()->route('vendor.offers.index')->with('success', 'Job offer created successfully!');
    }

    public function show(Offer $offer)
    {
        $offer->load(['jobApplication.user.profile', 'jobApplication.jobListing', 'activities']);
        return view('backend.vendor.offers.show', compact('offer'));
    }

    public function edit(Offer $offer)
    {
        return view('backend.vendor.offers.edit', compact('offer'));
    }

    public function update(Request $request, Offer $offer)
    {
        $request->validate([
            'salary' => 'required|integer|min:0',
            'start_date' => 'required|date',
            'expiry_date' => 'required|date|after:today',
            'benefits' => 'nullable|string|max:1000',
            'terms' => 'nullable|string|max:2000',
            'notes' => 'nullable|string|max:1000'
        ]);

        $offer->update($request->all());
        
        $offer->activities()->create([
            'action' => 'updated',
            'description' => 'Job offer details were updated',
            'metadata' => ['updated_by' => auth()->id()]
        ]);
        
        return redirect()->route('vendor.offers.index')->with('success', 'Job offer updated successfully!');
    }

    public function withdraw(Offer $offer)
    {
        $offer->update(['status' => 'withdrawn']);
        
        $offer->activities()->create([
            'action' => 'withdrawn',
            'description' => 'Offer was withdrawn by employer',
            'metadata' => ['withdrawn_at' => now()]
        ]);
        
        return response()->json(['success' => true, 'message' => 'Offer withdrawn successfully!']);
    }
    
    public function sendEmail(Offer $offer)
    {
        try {
            $candidate = $offer->jobApplication->user;
            $job = $offer->jobApplication->jobListing;
            $company = $job->company;
            
            $subject = "Job Offer - {$job->title} at {$company->name}";
            $message = $this->buildOfferEmail($offer, $candidate, $job, $company);
            
            \Mail::raw($message, function ($mail) use ($candidate, $subject) {
                $mail->to($candidate->email, $candidate->name)
                     ->subject($subject);
            });
            
            $offer->activities()->create([
                'action' => 'email_sent',
                'description' => "Offer email sent to {$candidate->email}",
                'metadata' => [
                    'sent_at' => now(),
                    'recipient' => $candidate->email,
                    'subject' => $subject
                ]
            ]);
            
            return response()->json(['success' => true, 'message' => 'Offer email sent successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to send offer email.'], 500);
        }
    }
    
    private function buildOfferEmail($offer, $candidate, $job, $company)
    {
        return "Dear {$candidate->name},\n\n" .
               "We are pleased to extend a job offer for the position of {$job->title} at {$company->name}.\n\n" .
               "OFFER DETAILS:\n" .
               "Position: {$job->title}\n" .
               "Annual Salary: $" . number_format($offer->salary) . "\n" .
               "Start Date: {$offer->start_date->format('F j, Y')}\n" .
               ($offer->expiry_date ? "Offer Expires: {$offer->expiry_date->format('F j, Y')}\n" : "") .
               "\n" .
               ($offer->benefits ? "BENEFITS & PERKS:\n{$offer->benefits}\n\n" : "") .
               ($offer->terms ? "TERMS & CONDITIONS:\n{$offer->terms}\n\n" : "") .
               ($offer->notes ? "ADDITIONAL NOTES:\n{$offer->notes}\n\n" : "") .
               "Please review this offer carefully and let us know your decision by the expiry date.\n\n" .
               "We look forward to welcoming you to our team!\n\n" .
               "Best regards,\n" .
               "HR Team\n" .
               "{$company->name}";
    }
}