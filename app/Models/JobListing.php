<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * JobListing Model
 */
class JobListing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'job_category_id',
        'job_type_id',
        'title',
        'slug',
        'description',
        'requirements',
        'responsibilities',
        'location',
        'city',
        'state',
        'country',
        'employment_type',
        'work_type',
        'is_remote',
        'experience_level',
        'min_experience_years',
        'max_experience_years',
        'required_skills',
        'preferred_skills',
        'technologies',
        'salary_min',
        'salary_max',
        'salary_currency',
        'salary_type',
        'salary_negotiable',
        'benefits',
        'deadline',
        'positions_available',
        'application_instructions',
        'application_questions',
        'status',
        'priority',
        'is_featured',
        'is_urgent',
        'featured_until',
        'meta_title',
        'meta_description',
        'tags',
        'views',
        'applications_count',
        'shortlisted_count',
        'hired_count',
        'published_at',
        'expires_at',
    ];

    protected $casts = [
        'required_skills' => 'array',
        'preferred_skills' => 'array',
        'technologies' => 'array',
        'benefits' => 'array',
        'application_questions' => 'array',
        'tags' => 'array',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'salary_negotiable' => 'boolean',
        'is_featured' => 'boolean',
        'is_remote' => 'boolean',
        'is_urgent' => 'boolean',
        'deadline' => 'date',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'featured_until' => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function jobCategory(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class);
    }

    public function jobType(): BelongsTo
    {
        return $this->belongsTo(JobType::class);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }

    public function interviews(): HasMany
    {
        return $this->hasManyThrough(Interview::class, JobApplication::class, 'job_id', 'job_application_id');
    }
}