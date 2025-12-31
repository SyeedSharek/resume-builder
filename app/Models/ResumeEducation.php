<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeEducation extends Model
{
    protected $table = 'resume_educations';
    
    protected $fillable = [
        'resume_id', 'institution', 'degree', 'field_of_study',
        'start_date', 'end_date', 'is_current', 'grade',
        'description', 'location', 'sort_order'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean'
    ];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}