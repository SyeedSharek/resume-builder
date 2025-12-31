<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'provider',
        'service_type',
        'api_key',
        'secret_key',
        'config',
        'is_active',
        'rate_limit',
        'region',
        'is_fallback',
    ];

    protected $casts = [
        'config' => 'array',
        'is_active' => 'boolean',
        'is_fallback' => 'boolean',
    ];

    protected $hidden = [
        'api_key',
        'secret_key',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getStatusAttribute()
    {
        return $this->is_active ? 'active' : 'inactive';
    }

    public function getMaskedApiKeyAttribute()
    {
        return substr($this->api_key, 0, 8) . str_repeat('*', strlen($this->api_key) - 12) . substr($this->api_key, -4);
    }
}