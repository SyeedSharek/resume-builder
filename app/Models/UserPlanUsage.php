<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPlanUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'resumes_used',
        'ai_resumes_used',
        'premium_templates_used',
        'job_applications_used',
        'premium_jobs_used',
        'course_enrollments_used',
        'premium_courses_used',
        'usage_month',
    ];

    protected $casts = [
        'usage_month' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public static function getCurrentUsage($userId, $planId)
    {
        return static::firstOrCreate([
            'user_id' => $userId,
            'plan_id' => $planId,
            'usage_month' => now()->format('Y-m-01'),
        ]);
    }

    public function incrementUsage($type, $amount = 1)
    {
        $this->increment($type . '_used', $amount);
    }

    public function canUse($type, $limit)
    {
        if ($limit === -1) return true; // Unlimited
        
        $used = $this->{$type . '_used'};
        return $used < $limit;
    }
}