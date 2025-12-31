<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'completed',
        'is_completed',
        'completed_at',
        'progress_percentage'
    ];

    protected $casts = [
        'completed' => 'boolean',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'progress_percentage' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function getProgressBadgeAttribute()
    {
        return $this->completed 
            ? '<span class="badge bg-success">Completed</span>'
            : '<span class="badge bg-warning">In Progress</span>';
    }
}
