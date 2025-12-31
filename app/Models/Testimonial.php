<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use HasFactory;

    const TYPE_SAAS = 'saas';
    const TYPE_INSTRUCTOR = 'instructor';
    const TYPE_STUDENT = 'student';
    const TYPE_COURSE = 'course';
    const TYPE_RECRUITER_VENDOR = 'recruiter_vendor';
    const TYPE_ORGANIZATION = 'organization';

    protected $fillable = [
        'instructor_id',
        'student_id',
        'course_id',
        'student_name',
        'student_email',
        'student_avatar',
        'student_position',
        'student_company',
        'content',
        'type',
        'rating',
        'is_featured',
        'is_approved',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
        'rating' => 'integer',
    ];

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            self::TYPE_SAAS => 'SaaS Platform',
            self::TYPE_INSTRUCTOR => 'Instructor',
            self::TYPE_STUDENT => 'Student',
            self::TYPE_COURSE => 'Course',
            self::TYPE_RECRUITER_VENDOR => 'Recruiter/Vendor',
            self::TYPE_ORGANIZATION => 'Organization',
            default => 'Student'
        };
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}