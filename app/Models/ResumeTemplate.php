<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumeTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'thumbnail',
        'file_path',
        'is_premium',
        'is_active',
        'price',
        'category_id',
    ];

    /**
     * Category relationship
     */
    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class, 'category_id');
    }
}
