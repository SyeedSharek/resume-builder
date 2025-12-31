<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeAward extends Model
{
    protected $fillable = [
        'resume_id', 'title', 'issuer', 'date', 'description', 'sort_order'
    ];

    protected $casts = [
        'date' => 'date'
    ];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}