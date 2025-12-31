<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificateIssue extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'certificate_path',
        'issued_at',
        'certificate_number',
        'status'
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'issued' => '<span class="badge bg-success">Issued</span>',
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'revoked' => '<span class="badge bg-danger">Revoked</span>',
            default => '<span class="badge bg-secondary">Unknown</span>',
        };
    }
}
