<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeVolunteering extends Model
{
    protected $table = 'resume_volunteering';
    
    protected $fillable = [
        'resume_id', 'organization', 'role', 'start_date', 'end_date', 'is_current', 'description', 'sort_order'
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