<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revenue extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'source_type',
        'source_id',
        'amount',
        'currency',
        'commission_rate',
        'commission_amount',
        'net_amount',
        'payment_method',
        'transaction_id',
        'status',
        'revenue_date',
        'description',
        'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'revenue_date' => 'datetime',
        'metadata' => 'array'
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_REFUNDED = 'refunded';

    const SOURCE_SUBSCRIPTION = 'subscription';
    const SOURCE_COURSE = 'course';
    const SOURCE_JOB_POSTING = 'job_posting';
    const SOURCE_COMMISSION = 'commission';
    const SOURCE_OTHER = 'other';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function source()
    {
        return $this->morphTo();
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeBySource($query, $source)
    {
        return $query->where('source_type', $source);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('revenue_date', [$startDate, $endDate]);
    }

    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 2) . ' ' . strtoupper($this->currency);
    }

    public function getFormattedNetAmountAttribute()
    {
        return number_format($this->net_amount, 2) . ' ' . strtoupper($this->currency);
    }
}