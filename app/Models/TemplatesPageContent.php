<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplatesPageContent extends Model
{
    protected $fillable = [
        'section',
        'key',
        'value',
        'type',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public static function getBySection($section)
    {
        return self::where('section', $section)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->pluck('value', 'key');
    }

    public static function getValue($section, $key, $default = '')
    {
        return self::where('section', $section)
            ->where('key', $key)
            ->where('is_active', true)
            ->value('value') ?? $default;
    }
}