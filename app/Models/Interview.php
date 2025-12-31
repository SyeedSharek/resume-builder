<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_application_id',
        'scheduled_at',
        'location',
        'meeting_link',
        'meeting_platform',
        'notes',
        'checklist',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'checklist' => 'array',
    ];

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }
}