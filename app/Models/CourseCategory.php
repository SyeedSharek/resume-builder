<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CourseCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'icon',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Parent category
    public function parent()
    {
        return $this->belongsTo(CourseCategory::class, 'parent_id');
    }

    // Child categories
    public function children()
    {
        return $this->hasMany(CourseCategory::class, 'parent_id');
    }

    // Courses under this category
    public function courses()
    {
        return $this->hasMany(Course::class, 'category_id');
    }

    // Created by User
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Updated by User
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Mutators & Accessors
    |--------------------------------------------------------------------------
    */

    // Auto-generate slug from name if not provided
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    // Full category path (e.g., "Programming > Web > Laravel")
    public function getFullPathAttribute(): string
    {
        return $this->parent
            ? $this->parent->full_path . ' > ' . $this->name
            : $this->name;
    }

    // Scope: only active categories
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
