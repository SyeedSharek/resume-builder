<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResignationLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'company_name',
        'position',
        'manager_name',
        'resignation_date',
        'last_working_day',
        'reason',
        'content',
        'status',
        'template_id',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'resignation_date' => 'date',
        'last_working_day' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}