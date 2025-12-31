<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'start_date',
        'end_date',
        'status',
        'auto_renew',
        'payment_gateway',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'auto_renew' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function getOrderAttribute()
    {
        // Find the most recent order for this user and plan around the subscription start date
        return Order::where('user_id', $this->user_id)
            ->where('plan_id', $this->plan_id)
            ->where('status', 'completed')
            ->whereDate('created_at', '<=', $this->start_date)
            ->orderBy('created_at', 'desc')
            ->first();
    }

    public function isActive()
    {
        return $this->status === 'active' && $this->end_date->isFuture();
    }

    public function isExpired()
    {
        return $this->end_date->isPast();
    }

    public function daysRemaining()
    {
        if ($this->isExpired()) {
            return 0;
        }
        
        return $this->end_date->diffInDays(now());
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => 'success',
            'expired' => 'warning',
            'cancelled' => 'danger',
        ];

        return $badges[$this->status] ?? 'secondary';
    }
}