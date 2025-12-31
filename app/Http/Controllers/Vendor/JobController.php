<?php

namespace App\Http\Controllers\Vendor;

use App\Models\JobType;
use App\Models\JobListing;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class JobController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->companies()->first()?->id;

        $stats = [
            'total_jobs' => JobListing::where('company_id', $companyId)->count(),
            'active_jobs' => JobListing::where('company_id', $companyId)->where('status', 'active')->count(),
            'total_applications' => JobListing::where('company_id', $companyId)->withCount('jobApplications')->get()->sum('job_applications_count'),
            'urgent_jobs' => JobListing::where('company_id', $companyId)->where('priority', 'urgent')->count(),
        ];

        $categories = JobCategory::all();

        return view('backend.vendor.jobs.index', compact('stats', 'categories'));
    }

    public function data(Request $request)
    {
        $companyId = auth()->user()->companies()->first()?->id;
        $jobs = JobListing::with(['jobCategory', 'jobType'])->where('company_id', $companyId);

        // Apply filters
        if ($request->status && $request->status !== 'all') {
            $jobs->where('status', $request->status);
        }

        if ($request->priority && $request->priority !== 'all') {
            $jobs->where('priority', $request->priority);
        }

        if ($request->category && $request->category !== 'all') {
            $jobs->where('job_category_id', $request->category);
        }

        if ($request->work_type && $request->work_type !== 'all') {
            $jobs->where('work_type', $request->work_type);
        }

        return DataTables::of($jobs)
            ->addIndexColumn()
            ->addColumn('category_name', function ($job) {
                return $job->jobCategory->name ?? 'N/A';
            })
            ->addColumn('work_type', function ($job) {
                return ucfirst($job->work_type ?? 'on-site');
            })
            ->addColumn('salary_range', function ($job) {
                if ($job->salary_min && $job->salary_max) {
                    return '$' . number_format($job->salary_min) . ' - $' . number_format($job->salary_max);
                } elseif ($job->salary_min) {
                    return '$' . number_format($job->salary_min) . '+';
                }
                return 'Not specified';
            })
            ->addColumn('applications_count', function ($job) {
                return $job->jobApplications()->count();
            })
            ->addColumn('status_badge', function ($job) {
                $colors = ['active' => 'success', 'draft' => 'secondary', 'paused' => 'warning', 'closed' => 'danger', 'filled' => 'info'];
                return '<span class="badge bg-' . ($colors[$job->status] ?? 'secondary') . '">' . ucfirst($job->status) . '</span>';
            })
            ->addColumn('priority_badge', function ($job) {
                $colors = ['normal' => 'secondary', 'high' => 'warning', 'urgent' => 'danger'];
                $icons = ['normal' => '', 'high' => '<i class="bi bi-exclamation-circle me-1"></i>', 'urgent' => '<i class="bi bi-exclamation-triangle me-1"></i>'];
                return '<span class="badge bg-' . ($colors[$job->priority ?? 'normal']) . '">' . ($icons[$job->priority ?? 'normal']) . ucfirst($job->priority ?? 'normal') . '</span>';
            })
            ->addColumn('action', function ($job) {
                return '<div class="btn-group">
                    <a href="' . route('vendor.jobs.show', $job->id) . '" class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                    <a href="' . route('vendor.jobs.edit', $job->id) . '" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteJob(' . $job->id . ')" title="Delete"><i class="bi bi-trash"></i></button>
                </div>';
            })
            ->rawColumns(['status_badge', 'priority_badge', 'action'])
            ->make(true);
    }

    public function create()
    {
        $categories = JobCategory::all();
        $types = JobType::all();
        return view('backend.vendor.jobs.create', compact('categories', 'types'));
    }



    public function store(Request $request)
    {
        Log::info('Job store method called', ['request_data' => $request->all()]);

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'requirements' => 'required|string',
                'salary_min' => 'nullable|numeric',
                'salary_max' => 'nullable|numeric',
                'job_category_id' => 'required|exists:job_categories,id',
                'job_type_id' => 'required|exists:job_types,id',
            ]);

            $companyId = auth()->user()->companies()->first()?->id;
            Log::info('Company ID fetched', ['company_id' => $companyId]);

            $skillsArray = $request->required_skills ? array_map('trim', explode(',', $request->required_skills)) : null;
            $preferredSkillsArray = $request->preferred_skills ? array_map('trim', explode(',', $request->preferred_skills)) : null;
            $benefitsArray = $request->benefits ? array_map('trim', explode(',', $request->benefits)) : null;

            $job = JobListing::create([
                'company_id' => $companyId,
                'title' => $request->title,
                'slug' => \Illuminate\Support\Str::slug($request->title . '-' . time()),
                'description' => $request->description,
                'requirements' => $request->requirements,
                'responsibilities' => $request->responsibilities,
                'location' => $request->city . ', ' . $request->country,
                'city' => $request->city,
                'state' => $request->state,
                'country' => $request->country,
                'employment_type' => $request->employment_type,
                'work_type' => $request->work_type,
                'is_remote' => $request->work_type === 'remote',
                'experience_level' => $request->experience_level,
                'min_experience_years' => $request->min_experience_years,
                'max_experience_years' => $request->max_experience_years,
                'required_skills' => $skillsArray,
                'preferred_skills' => $preferredSkillsArray,
                'salary_min' => $request->salary_min,
                'salary_max' => $request->salary_max,
                'salary_type' => $request->salary_type ?? 'yearly',
                'salary_negotiable' => $request->has('salary_negotiable'),
                'benefits' => $benefitsArray,
                'deadline' => $request->deadline,
                'positions_available' => $request->positions_available ?? 1,
                'job_category_id' => $request->job_category_id,
                'job_type_id' => $request->job_type_id,
                'priority' => $request->priority ?? 'normal',
                'status' => $request->status ?? 'draft',
                'published_at' => $request->status === 'active' ? now() : null,
            ]);

            Log::info('Job created successfully', ['job_id' => $job->id]);

            return redirect()->route('vendor.jobs.index')->with('success', 'Job created successfully!');
        } catch (\Exception $e) {
            Log::error('Job creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->withErrors('Job creation failed: ' . $e->getMessage())->withInput();
        }
    }

    public function show(JobListing $job)
    {
        return view('backend.vendor.jobs.show', compact('job'));
    }

    public function edit(JobListing $job)
    {
        $categories = JobCategory::all();
        $types = JobType::all();
        return view('backend.vendor.jobs.edit', compact('job', 'categories', 'types'));
    }

    public function update(Request $request, JobListing $job)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',

            'job_category_id' => 'required|exists:job_categories,id',
            'job_type_id' => 'required|exists:job_types,id',
        ]);

        $skillsArray = $request->required_skills ? array_map('trim', explode(',', $request->required_skills)) : null;
        $preferredSkillsArray = $request->preferred_skills ? array_map('trim', explode(',', $request->preferred_skills)) : null;
        $benefitsArray = $request->benefits ? array_map('trim', explode(',', $request->benefits)) : null;

        $job->update([
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'responsibilities' => $request->responsibilities,
            'location' => $request->city . ', ' . $request->country,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'employment_type' => $request->employment_type,
            'work_type' => $request->work_type,
            'is_remote' => $request->work_type === 'remote',
            'experience_level' => $request->experience_level,
            'min_experience_years' => $request->min_experience_years,
            'max_experience_years' => $request->max_experience_years,
            'required_skills' => $skillsArray,
            'preferred_skills' => $preferredSkillsArray,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'salary_type' => $request->salary_type,
            'salary_negotiable' => $request->has('salary_negotiable'),
            'benefits' => $benefitsArray,
            'deadline' => $request->deadline,
            'positions_available' => $request->positions_available,
            'job_category_id' => $request->job_category_id,
            'job_type_id' => $request->job_type_id,
            'priority' => $request->priority,
            'status' => $request->status,
            'published_at' => $request->status === 'active' && !$job->published_at ? now() : $job->published_at,
        ]);

        return redirect()->route('vendor.jobs.index')->with('success', 'Job updated successfully!');
    }

    public function destroy(JobListing $job)
    {

        $job->delete();
        return response()->json(['success' => true, 'message' => 'Job deleted successfully!']);
    }
}
