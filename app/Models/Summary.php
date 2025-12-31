<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Summary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'resume_id',
        'summary',
    ];

    // ✅ যদি user relationship দরকার হয়
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ যদি resume relationship দরকার হয়
    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }
}
