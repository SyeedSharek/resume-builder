<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'phone',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Profile (one-to-one)
     */
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class, 'user_id');
    }

    /**
     * Experiences
     */
    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class, 'user_id');
    }

    /**
     * Skills
     */
    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class, 'user_id');
    }

    /**
     * Educations
     */
    public function educations(): HasMany
    {
        return $this->hasMany(Education::class, 'user_id');
    }

    /**
     * Projects
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'user_id');
    }

    /**
     * Certifications
     */
    public function certifications(): HasMany
    {
        return $this->hasMany(Certificate::class, 'user_id');
    }
}
