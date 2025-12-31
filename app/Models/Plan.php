<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'duration_days', 'is_free', 'is_popular',
        'max_resumes', 'ai_resume_builder', 'max_premium_templates',
        'max_job_applications', 'premium_job_access',
        'max_course_enrollments', 'premium_course_access', 'free_premium_courses',
        'profile_advertising', 'priority_support', 'features', 'status'
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'is_free' => 'boolean',
        'is_popular' => 'boolean',
        'ai_resume_builder' => 'boolean',
        'premium_job_access' => 'boolean',
        'premium_course_access' => 'boolean',
        'profile_advertising' => 'boolean',
        'priority_support' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($plan) {
            if (empty($plan->slug)) {
                $plan->slug = Str::slug($plan->name);
            }
        });
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function scopePaid($query)
    {
        return $query->where('is_free', false);
    }

    public function getIsActiveAttribute()
    {
        return $this->status === 'active';
    }

    public function getBillingCycleAttribute()
    {
        return $this->duration_days >= 365 ? 'yearly' : 'monthly';
    }

    public function getFormattedPriceAttribute()
    {
        return $this->is_free ? 'Free' : '$' . number_format($this->price, 2);
    }

    public function hasUnlimitedResumes()
    {
        return $this->max_resumes === -1;
    }

    public function hasUnlimitedJobApplications()
    {
        return $this->max_job_applications === -1;
    }

    public function hasUnlimitedCourseEnrollments()
    {
        return $this->max_course_enrollments === -1;
    }

    public function canUseAI()
    {
        return $this->ai_resume_builder;
    }

    public function canAccessPremiumJobs()
    {
        return $this->premium_job_access;
    }

    public function canAccessPremiumCourses()
    {
        return $this->premium_course_access;
    }

    public function hasProfileAdvertising()
    {
        return $this->profile_advertising;
    }
}