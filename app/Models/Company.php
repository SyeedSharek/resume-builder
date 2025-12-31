<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Company Model
 */
class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'email',
        'phone',
        'website',
        'description',
        'logo',
        'cover_image',
        'industry',
        'company_size',
        'company_size_range',
        'founded_year',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'latitude',
        'longitude',
        'timezone',
        'social_links',
        'tags',
        'verification_status',
        'verified_at',
        'status',
        'rating',
        'review_count',
        'job_count',
        'view_count',
        'is_featured',
        'featured_until',
        'tax_id',
        'registration_number',
    ];

    protected $casts = [
        'social_links' => 'array',
        'tags' => 'array',
        'verified_at' => 'datetime',
        'featured_until' => 'datetime',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'rating' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobListings(): HasMany
    {
        return $this->hasMany(JobListing::class);
    }

    public function companyReviews(): HasMany
    {
        return $this->hasMany(CompanyReview::class);
    }
}