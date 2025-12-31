<?php

namespace App\Http\Controllers\Customer;

use App\Models\SavedJob;
use App\Models\JobListing;
use App\Models\JobAlert;
use App\Models\JobCategory;
use App\Models\JobType;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Resume;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{



    public function index(Request $request)
    {
        $user = Auth::user();

        // Get filter parameters
        $search = $request->get('search');
        $category = $request->get('category');
        $location = $request->get('location');
        $workType = $request->get('work_type');
        $employmentType = $request->get('employment_type');
        $experienceLevel = $request->get('experience_level');
        $salaryMin = $request->get('salary_min');
        $salaryMax = $request->get('salary_max');
        $sort = $request->get('sort', 'latest');

        // Build query
        $query = JobListing::with(['company', 'jobCategory', 'jobType'])
            ->where('status', 'active')
            ->where('published_at', '<=', now())
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });

        // Apply filters
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereJsonContains('required_skills', $search)
                    ->orWhereJsonContains('tags', $search);
            });
        }

        if ($category) {
            $query->where('job_category_id', $category);
        }

        if ($location) {
            $query->where(function ($q) use ($location) {
                $q->where('location', 'like', "%{$location}%")
                    ->orWhere('city', 'like', "%{$location}%")
                    ->orWhere('state', 'like', "%{$location}%")
                    ->orWhere('country', 'like', "%{$location}%");
            });
        }

        if ($workType) {
            $query->where('work_type', $workType);
        }

        if ($employmentType) {
            $query->where('employment_type', $employmentType);
        }

        if ($experienceLevel) {
            $query->where('experience_level', $experienceLevel);
        }

        if ($salaryMin) {
            $query->where('salary_max', '>=', $salaryMin);
        }

        if ($salaryMax) {
            $query->where('salary_min', '<=', $salaryMax);
        }

        // Apply sorting
        switch ($sort) {
            case 'salary_high':
                $query->orderBy('salary_max', 'desc');
                break;
            case 'salary_low':
                $query->orderBy('salary_min', 'asc');
                break;
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'featured':
                $query->orderBy('is_featured', 'desc')->orderBy('published_at', 'desc');
                break;
            default:
                $query->orderBy('published_at', 'desc');
        }

        $jobs_details = $query->paginate(12);

        // Get filter options
        $categories = JobCategory::orderBy('name')->get();
        $jobTypes = JobType::orderBy('name')->get();
        $locations = JobListing::select('city', 'state', 'country')
            ->whereNotNull('city')
            ->distinct()
            ->orderBy('city')
            ->limit(20)
            ->get()
            ->map(function ($job) {
                return $job->city . ($job->state ? ', ' . $job->state : '') . ($job->country ? ', ' . $job->country : '');
            })
            ->unique()
            ->values();

        // Get statistics
        $totalJobs = JobListing::where('status', 'active')->count();
        $featuredJobs = JobListing::where('status', 'active')->where('is_featured', true)->count();
        $remoteJobs = JobListing::where('status', 'active')->where('is_remote', true)->count();
        $todayJobs = JobListing::where('status', 'active')
            ->whereDate('published_at', today())
            ->count();


        // Collect job statuses per job
        $job_statuses = [];
        foreach ($jobs_details as $job) {
            $saved = SavedJob::where('user_id', $user->id)->where('job_id', $job->id)->exists();
            $applied = JobApplication::where('user_id', $user->id)
                ->where('job_id', $job->id)
                ->first();

            if ($applied) {
                $status = match ($applied->status) {
                    'applied' => 'Applied',
                    'interviewed' => 'Interview',
                    'rejected' => 'Rejected',
                    'offer' => 'Offered',
                    default => '',
                };
            } elseif ($saved) {
                $status = 'Saved';
            } else {
                $status = null;
            }

            $job_statuses[$job->id] = $status;
        }

        // Counts for tab badges
        $savedCount = SavedJob::where('user_id', $user->id)->count();
        $appliedCount = JobApplication::where('user_id', $user->id)->where('status', 'applied')->count();
        $interviewedCount = JobApplication::where('user_id', $user->id)->where('status', 'interviewed')->count();
        $rejectedCount = JobApplication::where('user_id', $user->id)->where('status', 'rejected')->count();
        $offerCount = JobApplication::where('user_id', $user->id)->where('status', 'offer')->count();

        return view('frontend.jobs.list', compact(
            'jobs_details',
            'job_statuses',
            'savedCount',
            'appliedCount',
            'interviewedCount',
            'rejectedCount',
            'offerCount',
            'categories',
            'jobTypes',
            'locations',
            'totalJobs',
            'featuredJobs',
            'remoteJobs',
            'todayJobs'
        ));
    }




    public function filter(Request $request)
    {
        $user = Auth::user();
        $type = $request->type; // all, saved, applied, interview, rejected

        $jobs_query = JobListing::latest();

        if ($type === 'saved') {
            $jobs_query = $jobs_query->whereIn('id', SavedJob::where('user_id', $user->id)->pluck('job_id'));
        } elseif ($type === 'applied') {
            $jobs_query = $jobs_query->whereIn('id', JobApplication::where('user_id', $user->id)
                ->where('status', 'applied')->pluck('job_id'));
        } elseif ($type === 'interview' || $type === 'interviewed') {
            // Align with index() mapping which uses 'interviewed'
            $jobs_query = $jobs_query->whereIn('id', JobApplication::where('user_id', $user->id)
                ->where('status', 'interviewed')->pluck('job_id'));
        } elseif ($type === 'rejected') {
            $jobs_query = $jobs_query->whereIn('id', JobApplication::where('user_id', $user->id)
                ->where('status', 'rejected')->pluck('job_id'));
        } elseif ($type === 'offer') {
            $jobs_query = $jobs_query->whereIn('id', JobApplication::where('user_id', $user->id)
                ->where('status', 'offer')->pluck('job_id'));
        }

        $jobs_details = $jobs_query->paginate(6);

        // Build job_statuses for badges, same as index()
        $job_statuses = [];
        foreach ($jobs_details as $job) {
            $saved = SavedJob::where('user_id', $user->id)->where('job_id', $job->id)->exists();
            $applied = JobApplication::where('user_id', $user->id)
                ->where('job_id', $job->id)
                ->first();

            if ($applied) {
                $status = match ($applied->status) {
                    'applied' => 'Applied',
                    'interviewed' => 'Interview',
                    'rejected' => 'Rejected',
                    'offer' => 'Offered',
                    default => 'Applied',
                };
            } elseif ($saved) {
                $status = 'Saved';
            } else {
                $status = null;
            }
            $job_statuses[$job->id] = $status;
        }

        // Return only the partial that renders the table body and pagination
        return view('frontend.jobs.partials.job_table', compact('jobs_details', 'job_statuses'))->render();
    }

    public function saveJob($job_id)
    {

        $user = Auth::user();

        // check already saved
        $alreadySaved = SavedJob::where('user_id', $user->id)
            ->where('job_id', $job_id)
            ->first();

        if ($alreadySaved) {

            return response()->json([
                'status' => 'error',
                'message' => 'You already saved this job.'
            ]);
        }

        // save new
        SavedJob::create([
            'user_id' => $user->id,
            'job_id' => $job_id,
        ]);


        return response()->json([
            'status' => 'success',
            'message' => 'Job saved successfully.'
        ]);
    }


    public function applyJob(Request $request, $job_id)
    {



        $user = Auth::user();

        // Check if already applied
        $alreadyApplied = JobApplication::where('user_id', $user->id)
            ->where('job_id', $job_id)
            ->first();

        if ($alreadyApplied) {
            return response()->json([
                'status' => 'error',
                'message' => 'You already applied for this job.'
            ]);
        }

        // Validate request
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'resume_option' => 'required|in:existing,upload',
            'resume_id' => 'required_if:resume_option,existing|nullable|exists:resumes,id',
            'resume_file' => 'required_if:resume_option,upload|file|mimes:pdf,doc,docx|max:5120',
            'cover_letter_option' => 'nullable|in:existing,write',
            'cover_letter_id' => 'required_if:cover_letter_option,existing|nullable|exists:cover_letters,id',
            'cover_letter_text' => 'nullable|string|max:2000',
            'terms_accepted' => 'required|accepted'
        ]);

        $resumeId = null;
        $coverLetterId = null;
        $coverLetterText = null;

        // Handle resume selection or upload
        if ($request->resume_option === 'existing') {
            $resumeId = $request->resume_id;
        } elseif ($request->resume_option === 'upload' && $request->hasFile('resume_file')) {
            $file = $request->file('resume_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('resumes', $filename, 'public');

            $resume = Resume::create([
                'user_id' => $user->id,
                'first_name' => $request->first_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'last_name' => $request->last_name,
                'title' => $request->first_name . ' ' . $request->last_name . ' Resume',
                'file_path' => $path,
                'file_name' => $filename
            ]);

            $resumeId = $resume->id;
        }

        // Handle cover letter
        if ($request->cover_letter_option === 'existing') {
            $coverLetterId = $request->cover_letter_id;
        } elseif ($request->cover_letter_option === 'write') {
            $coverLetterText = $request->cover_letter_text;
        }

        // Create job application
        $application = JobApplication::create([
            'user_id' => $user->id,
            'job_id' => $job_id,
            'resume_id' => $resumeId,
            'cover_letter_id' => $coverLetterId,
            'status' => 'applied',
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'cover_letter' => $coverLetterText,
            'additional_answers' => $request->additional_answers ? json_encode($request->additional_answers) : null,
            'applied_at' => now()
        ]);

        // Update job applications count
        JobListing::where('id', $job_id)->increment('applications_count');

        return response()->json([
            'status' => 'success',
            'message' => 'Application submitted successfully!'
        ]);
    }



    public function interviewJob($job_id)
    {
        $user = Auth::user();

        // check resume exists
        $resume = Resume::where('user_id', $user->id)->first();
        if (!$resume) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please upload your resume before applying.'
            ]);
        }

        // check if application already exists
        $application = JobApplication::where('user_id', $user->id)
            ->where('job_id', $job_id)
            ->first();

        if ($application) {
            if ($application->status === 'interviewed') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You already updated for interview.'
                ]);
            } else {
                $application->update([
                    'status'    => 'interviewed',
                    'resume_id' => $resume->id,
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Status updated to interviewed.',
                    'data'   => $application
                ]);
            }
        }

        // create new application
        $application = JobApplication::create([
            'user_id'   => $user->id,
            'job_id'    => $job_id,
            'resume_id' => $resume->id,
            'status'    => 'interviewed',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Job application processed successfully!',
            'data'   => $application
        ]);
    }


    public function rejectJob($job_id)
    {
        $user = Auth::user();

        // check resume exists
        $resume = Resume::where('user_id', $user->id)->first();
        if (!$resume) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please upload your resume before applying.'
            ]);
        }

        // check if application already exists
        $application = JobApplication::where('user_id', $user->id)
            ->where('job_id', $job_id)
            ->first();

        if ($application) {
            if ($application->status === 'rejected') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You already updated for reject.'
                ]);
            } else {
                $application->update([
                    'status'    => 'rejected',
                    'resume_id' => $resume->id,
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Status updated to Rejected.',
                    'data'   => $application
                ]);
            }
        }

        // create new application
        $application = JobApplication::create([
            'user_id'   => $user->id,
            'job_id'    => $job_id,
            'resume_id' => $resume->id,
            'status'    => 'rejected',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Job application processed successfully!',
            'data'   => $application
        ]);
    }

    public function alerts()
    {
        $user = Auth::user();
        $alerts = JobAlert::where('user_id', $user->id)->latest()->paginate(10);

        return view('frontend.customer.jobs.alerts', compact('alerts'));
    }

    public function createAlert(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'keywords' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'frequency' => 'required|in:daily,weekly,monthly'
        ]);

        JobAlert::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'keywords' => $request->keywords,
            'location' => $request->location,
            'frequency' => $request->frequency,
            'is_active' => true
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Job alert created successfully!'
        ]);
    }

    public function deleteAlert($id)
    {
        $alert = JobAlert::where('user_id', Auth::id())->findOrFail($id);
        $alert->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Job alert deleted successfully!'
        ]);
    }

    public function savedJobs()
    {
        $user = Auth::user();
        $savedJobs = SavedJob::where('user_id', $user->id)
            ->with('job')
            ->latest()
            ->paginate(10);

        return view('frontend.customer.jobs.saved', compact('savedJobs'));
    }

    public function appliedJobs()
    {

        $user = Auth::user();
        $appliedJobs = JobApplication::where('user_id', $user->id)
            ->where('status', 'applied')
            ->with('job')
            ->latest()
            ->paginate(10);

        return view('frontend.customer.jobs.applied', compact('appliedJobs'));
    }

    public function interviewJobs()
    {
        $user = Auth::user();
        $interviewJobs = JobApplication::where('user_id', $user->id)
            ->where('status', 'interviewed')
            ->with('job')
            ->latest()
            ->paginate(10);

        return view('frontend.customer.jobs.interviews', compact('interviewJobs'));
    }

    public function rejectedJobs()
    {
        $user = Auth::user();
        $rejectedJobs = JobApplication::where('user_id', $user->id)
            ->where('status', 'rejected')
            ->with('job')
            ->latest()
            ->paginate(10);

        return view('frontend.customer.jobs.rejected', compact('rejectedJobs'));
    }

    public function show($id)
    {
        $user = Auth::user();

        $job = JobListing::with(['company', 'jobCategory', 'jobType'])
            ->where('status', 'active')
            ->findOrFail($id);

        // Increment view count
        $job->increment('views');

        // Check if user has saved or applied for this job
        $isSaved = SavedJob::where('user_id', $user->id)
            ->where('job_id', $job->id)
            ->exists();

        $application = JobApplication::where('user_id', $user->id)
            ->where('job_id', $job->id)
            ->first();

        // Get similar jobs
        $similarJobs = JobListing::with(['company', 'jobCategory'])
            ->where('status', 'active')
            ->where('id', '!=', $job->id)
            ->where(function ($query) use ($job) {
                $query->where('job_category_id', $job->job_category_id)
                    ->orWhere('location', 'like', '%' . $job->city . '%')
                    ->orWhere('experience_level', $job->experience_level);
            })
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        // Get company other jobs
        $companyJobs = JobListing::with(['jobCategory'])
            ->where('status', 'active')
            ->where('company_id', $job->company_id)
            ->where('id', '!=', $job->id)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        return view('frontend.jobs.show', compact(
            'job',
            'isSaved',
            'application',
            'similarJobs',
            'companyJobs'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');

        if (!$query) {
            return response()->json([]);
        }

        $results = [];

        if ($type === 'all' || $type === 'jobs') {
            $jobs = JobListing::where('status', 'active')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                })
                ->with('company')
                ->limit(5)
                ->get();

            foreach ($jobs as $job) {
                $results[] = [
                    'type' => 'job',
                    'title' => $job->title,
                    'subtitle' => $job->company->name . ' • ' . $job->location,
                    'url' => route('customer.jobs.show', $job->id)
                ];
            }
        }

        if ($type === 'all' || $type === 'companies') {
            $companies = Company::where('status', 'active')
                ->where('name', 'like', "%{$query}%")
                ->limit(3)
                ->get();

            foreach ($companies as $company) {
                $results[] = [
                    'type' => 'company',
                    'title' => $company->name,
                    'subtitle' => $company->industry . ' • ' . $company->city,
                    'url' => '#'
                ];
            }
        }

        return response()->json($results);
    }

    public function unsaveJob($job_id)
    {
        $user = Auth::user();

        $savedJob = SavedJob::where('user_id', $user->id)
            ->where('job_id', $job_id)
            ->first();

        if (!$savedJob) {
            return response()->json([
                'status' => 'error',
                'message' => 'Job not found in saved list.'
            ]);
        }

        $savedJob->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Job removed from saved list.'
        ]);
    }
}
