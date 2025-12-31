<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * SocialAccount Model
 */
class SocialAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'provider',
        'provider_id',
        'provider_token',
        'refresh_token',
        'token_expires_at',
        'name',
        'email',
        'avatar',
        'profile_data',
        'status',
        'last_used_at',
        'login_count',
        'scopes',
        'nickname',
        'locale',
        'timezone',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'profile_data' => 'array',
        'last_used_at' => 'datetime',
        'scopes' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}