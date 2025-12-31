<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeReference extends Model
{
    protected $fillable = [
        'resume_id', 'name', 'title', 'company', 'email', 'phone', 'relationship', 'sort_order'
    ];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}