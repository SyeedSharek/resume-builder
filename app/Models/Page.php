<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'body',
        'is_published',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'meta_image',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}