<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumePublication extends Model
{
    protected $fillable = [
        'resume_id', 'title', 'publisher', 'publication_date', 'url', 'description', 'sort_order'
    ];

    protected $casts = [
        'publication_date' => 'date'
    ];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}