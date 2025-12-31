<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiQuota extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'role_id',
        'quota_type',
        'limit_value',
        'period',
        'is_active',
        'overage_cost',
        'allow_overage',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'allow_overage' => 'boolean',
        'overage_cost'  => 'decimal:4',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function getStatusAttribute()
    {
        return $this->is_active ? 'active' : 'inactive';
    }
}
