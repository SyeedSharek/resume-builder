<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'status'
    ];

    public function applications()
    {
        return $this->hasMany(JobListing::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
