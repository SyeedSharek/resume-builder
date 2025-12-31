<?php
namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    // Explicitly define table name if not default
    protected $table = 'roles';

    // Mass-assignable fields
    protected $fillable = [
        'name',
        'guard_name',
        'description',
        'is_active',
    ];

    // Type casting for booleans, arrays, etc.
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Example: If you want roles to have many users
    public function users(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->morphedByMany(User::class, 'model', 'model_has_roles', 'role_id', 'model_id');
    }

    // Example: If you want to filter only active roles
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
