<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserSubscription;
use App\Models\UserPlanUsage;
use App\Models\Plan;

class PlanLimitService
{
    public function getUserCurrentPlan(User $user): ?Plan
    {
        $subscription = UserSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->with('plan')
            ->first();

        return $subscription ? $subscription->plan : $this->getFreePlan();
    }

    public function getFreePlan(): Plan
    {
        return Plan::where('is_free', true)->first() ?? $this->createDefaultFreePlan();
    }

    private function createDefaultFreePlan(): Plan
    {
        return Plan::create([
            'name' => 'Free',
            'slug' => 'free',
            'description' => 'Basic features for getting started',
            'price' => 0,
            'is_free' => true,
            'max_resumes' => -1,
            'ai_resume_builder' => false,
            'max_premium_templates' => 0,
            'max_job_applications' => -1,
            'premium_job_access' => false,
            'max_course_enrollments' => -1,
            'premium_course_access' => false,
            'free_premium_courses' => 0,
            'profile_advertising' => false,
            'priority_support' => false,
        ]);
    }

    public function canCreateResume(User $user): bool
    {
        $plan = $this->getUserCurrentPlan($user);
        if ($plan->max_resumes === -1) return true;

        $usage = UserPlanUsage::getCurrentUsage($user->id, $plan->id);
        return $usage->canUse('resumes', $plan->max_resumes);
    }

    public function canUseAIResumeBuilder(User $user): bool
    {
        $plan = $this->getUserCurrentPlan($user);
        return $plan->ai_resume_builder;
    }

    public function canUsePremiumTemplate(User $user): bool
    {
        $plan = $this->getUserCurrentPlan($user);
        if ($plan->max_premium_templates === -1) return true;
        if ($plan->max_premium_templates === 0) return false;

        $usage = UserPlanUsage::getCurrentUsage($user->id, $plan->id);
        return $usage->canUse('premium_templates', $plan->max_premium_templates);
    }

    public function canApplyToJob(User $user, $isPremium = false): bool
    {
        $plan = $this->getUserCurrentPlan($user);
        
        if ($isPremium && !$plan->premium_job_access) {
            return false;
        }

        if ($plan->max_job_applications === -1) return true;

        $usage = UserPlanUsage::getCurrentUsage($user->id, $plan->id);
        return $usage->canUse('job_applications', $plan->max_job_applications);
    }

    public function canEnrollInCourse(User $user, $isPremium = false): bool
    {
        $plan = $this->getUserCurrentPlan($user);
        
        if ($isPremium && !$plan->premium_course_access) {
            // Check if user has free premium courses available
            if ($plan->free_premium_courses > 0) {
                $usage = UserPlanUsage::getCurrentUsage($user->id, $plan->id);
                return $usage->canUse('premium_courses', $plan->free_premium_courses);
            }
            return false;
        }

        if ($plan->max_course_enrollments === -1) return true;

        $usage = UserPlanUsage::getCurrentUsage($user->id, $plan->id);
        return $usage->canUse('course_enrollments', $plan->max_course_enrollments);
    }

    public function incrementUsage(User $user, string $type, int $amount = 1): void
    {
        $plan = $this->getUserCurrentPlan($user);
        $usage = UserPlanUsage::getCurrentUsage($user->id, $plan->id);
        $usage->incrementUsage($type, $amount);
    }

    public function getUserUsage(User $user): ?UserPlanUsage
    {
        $plan = $this->getUserCurrentPlan($user);
        return UserPlanUsage::getCurrentUsage($user->id, $plan->id);
    }

    public function getRemainingLimits(User $user): array
    {
        $plan = $this->getUserCurrentPlan($user);
        $usage = UserPlanUsage::getCurrentUsage($user->id, $plan->id);

        return [
            'resumes' => $plan->max_resumes === -1 ? 'unlimited' : max(0, $plan->max_resumes - $usage->resumes_used),
            'premium_templates' => $plan->max_premium_templates === -1 ? 'unlimited' : max(0, $plan->max_premium_templates - $usage->premium_templates_used),
            'job_applications' => $plan->max_job_applications === -1 ? 'unlimited' : max(0, $plan->max_job_applications - $usage->job_applications_used),
            'course_enrollments' => $plan->max_course_enrollments === -1 ? 'unlimited' : max(0, $plan->max_course_enrollments - $usage->course_enrollments_used),
            'premium_courses' => max(0, $plan->free_premium_courses - $usage->premium_courses_used),
        ];
    }
}