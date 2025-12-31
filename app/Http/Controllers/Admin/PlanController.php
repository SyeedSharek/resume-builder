<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $query = Plan::withCount('subscriptions');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $plans = $query->latest()->paginate(20);

        $stats = [
            'total_plans' => Plan::count(),
            'active_plans' => Plan::where('status', 'active')->count(),
            'free_plans' => Plan::where('is_free', true)->count(),
            'paid_plans' => Plan::where('is_free', false)->count(),
            'total_subscriptions' => Subscription::count(),
            'monthly_revenue' => Subscription::join('plans', 'user_subscriptions.plan_id', '=', 'plans.id')
                ->where('user_subscriptions.status', 'active')
                ->sum('plans.price'),
        ];

        return view('backend.admin.plans.index', compact('plans', 'stats'));
    }

    public function create()
    {
        return view('backend.admin.plans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'is_free' => 'boolean',
            'is_popular' => 'boolean',
            'max_resumes' => 'required|integer|min:-1',
            'ai_resume_builder' => 'boolean',
            'max_premium_templates' => 'required|integer|min:-1',
            'max_job_applications' => 'required|integer|min:-1',
            'premium_job_access' => 'boolean',
            'max_course_enrollments' => 'required|integer|min:-1',
            'premium_course_access' => 'boolean',
            'free_premium_courses' => 'required|integer|min:-1',
            'profile_advertising' => 'boolean',
            'priority_support' => 'boolean',
            'features' => 'nullable|array',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        
        Plan::create($data);
        
        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan created successfully.');
    }

    public function show(Plan $plan)
    {
        $plan->load(['subscriptions.user']);
        
        $metrics = [
            'active_subscriptions' => $plan->subscriptions()->where('status', 'active')->count(),
            'total_revenue' => $plan->subscriptions()->where('status', 'active')->count() * $plan->price,
            'conversion_rate' => 0, // Calculate based on your metrics
        ];

        return view('backend.admin.plans.show', compact('plan', 'metrics'));
    }

    public function edit(Plan $plan)
    {
        return view('backend.admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'is_free' => 'boolean',
            'is_popular' => 'boolean',
            'max_resumes' => 'required|integer|min:-1',
            'ai_resume_builder' => 'boolean',
            'max_premium_templates' => 'required|integer|min:-1',
            'max_job_applications' => 'required|integer|min:-1',
            'premium_job_access' => 'boolean',
            'max_course_enrollments' => 'required|integer|min:-1',
            'premium_course_access' => 'boolean',
            'free_premium_courses' => 'required|integer|min:-1',
            'profile_advertising' => 'boolean',
            'priority_support' => 'boolean',
            'features' => 'nullable|array',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->all();
        if ($request->name !== $plan->name) {
            $data['slug'] = Str::slug($request->name);
        }
        
        $plan->update($data);
        
        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan updated successfully.');
    }

    public function destroy(Plan $plan)
    {
        if ($plan->subscriptions()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete plan with active subscriptions.');
        }

        $plan->delete();
        
        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan deleted successfully.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'plans' => 'required|array',
            'plans.*' => 'exists:plans,id',
        ]);

        $plans = Plan::whereIn('id', $request->plans);

        switch ($request->action) {
            case 'activate':
                $plans->update(['status' => 'active']);
                $message = 'Selected plans activated successfully.';
                break;
            case 'deactivate':
                $plans->update(['status' => 'inactive']);
                $message = 'Selected plans deactivated successfully.';
                break;
            case 'delete':
                $plansWithSubs = $plans->has('subscriptions')->count();
                if ($plansWithSubs > 0) {
                    return redirect()->back()
                        ->with('error', 'Cannot delete plans with active subscriptions.');
                }
                $plans->delete();
                $message = 'Selected plans deleted successfully.';
                break;
        }

        return redirect()->back()->with('success', $message);
    }

    public function export(Request $request)
    {
        $plans = Plan::withCount('subscriptions')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->get();

        $filename = 'plans_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($plans) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'ID', 'Name', 'Price', 'Duration', 'Max Resumes', 'AI Builder', 
                'Premium Templates', 'Job Applications', 'Course Enrollments', 
                'Subscriptions', 'Status'
            ]);

            foreach ($plans as $plan) {
                fputcsv($file, [
                    $plan->id,
                    $plan->name,
                    $plan->formatted_price,
                    $plan->duration_days . ' days',
                    $plan->hasUnlimitedResumes() ? 'Unlimited' : $plan->max_resumes,
                    $plan->ai_resume_builder ? 'Yes' : 'No',
                    $plan->max_premium_templates === -1 ? 'Unlimited' : $plan->max_premium_templates,
                    $plan->hasUnlimitedJobApplications() ? 'Unlimited' : $plan->max_job_applications,
                    $plan->hasUnlimitedCourseEnrollments() ? 'Unlimited' : $plan->max_course_enrollments,
                    $plan->subscriptions_count,
                    $plan->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}