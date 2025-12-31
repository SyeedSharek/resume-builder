<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    protected $fillable = [
        'user_id',
        'notifications',
        'display',
        'privacy'
    ];

    protected $casts = [
        'notifications' => 'array',
        'display' => 'array',
        'privacy' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}