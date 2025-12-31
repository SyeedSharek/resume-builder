<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeCertification extends Model
{
    protected $fillable = [
        'resume_id', 'name', 'issuing_organization', 'issue_date',
        'expiration_date', 'credential_id', 'credential_url', 'sort_order'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiration_date' => 'date'
    ];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}