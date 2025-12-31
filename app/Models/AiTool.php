<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiTool extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'provider',
        'settings',
        'role_access',
        'is_active',
        'request_limit',
        'cost_per_request',
    ];

    protected $casts = [
        'settings' => 'array',
        'role_access' => 'array',
        'is_active' => 'boolean',
        'cost_per_request' => 'decimal:4',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getStatusAttribute()
    {
        return $this->is_active ? 'active' : 'inactive';
    }
}