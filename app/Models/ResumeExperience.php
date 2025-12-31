<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeExperience extends Model
{
    protected $table = 'resume_experiences';
    
    protected $fillable = [
        'resume_id', 'job_title', 'company_name', 'location',
        'start_date', 'end_date', 'is_current', 'description',
        'employment_type', 'achievements', 'sort_order'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
        'achievements' => 'array'
    ];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}