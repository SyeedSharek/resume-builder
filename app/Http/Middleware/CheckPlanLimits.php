<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\PlanLimitService;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanLimits
{
    protected $planLimitService;

    public function __construct(PlanLimitService $planLimitService)
    {
        $this->planLimitService = $planLimitService;
    }

    public function handle(Request $request, Closure $next, string $feature): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $canAccess = false;

        switch ($feature) {
            case 'resume':
                $canAccess = $this->planLimitService->canCreateResume($user);
                break;
            case 'ai_resume':
                $canAccess = $this->planLimitService->canUseAIResumeBuilder($user);
                break;
            case 'premium_template':
                $canAccess = $this->planLimitService->canUsePremiumTemplate($user);
                break;
            case 'job_application':
                $canAccess = $this->planLimitService->canApplyToJob($user);
                break;
            case 'premium_job':
                $canAccess = $this->planLimitService->canApplyToJob($user, true);
                break;
            case 'course_enrollment':
                $canAccess = $this->planLimitService->canEnrollInCourse($user);
                break;
            case 'premium_course':
                $canAccess = $this->planLimitService->canEnrollInCourse($user, true);
                break;
        }

        if (!$canAccess) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Plan limit exceeded',
                    'message' => 'Please upgrade your plan to access this feature.',
                    'upgrade_url' => route('pricing.index')
                ], 403);
            }

            return redirect()->route('pricing.index')
                ->with('error', 'Please upgrade your plan to access this feature.');
        }

        return $next($request);
    }
}