<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Profile Model
 */
class Profile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'summary',
        'first_name',
        'last_name',
        'middle_name',
        'date_of_birth',
        'gender',
        'profile_photo',
        'cover_photo',
        'phone',
        'alternate_phone',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'country',
        'postal_code',
        'latitude',
        'longitude',
        'timezone',
        'current_salary',
        'expected_salary',
        'salary_currency',
        'salary_type',
        'employment_type',
        'current_job_title',
        'current_company',
        'experience_level',
        'total_experience_years',
        'total_experience_months',
        'linkedin_url',
        'github_url',
        'twitter_url',
        'portfolio_url',
        'website_url',
        'other_social_links',
        'job_preferences',
        'notification_preferences',
        'privacy_settings',
        'profile_completion',
        'completion_percentage',
        'is_verified',
        'verified_at',
        'visibility',
        'is_searchable',
        'available_for_work',
        'open_to_relocation',
        'open_to_remote',
        'profile_views',
        'resume_views',
        'connection_count',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'current_salary' => 'decimal:2',
        'expected_salary' => 'decimal:2',
        'other_social_links' => 'array',
        'job_preferences' => 'array',
        'notification_preferences' => 'array',
        'privacy_settings' => 'array',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'is_searchable' => 'boolean',
        'available_for_work' => 'boolean',
        'open_to_relocation' => 'boolean',
        'open_to_remote' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}