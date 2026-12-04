<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_PARTIAL = 'partial';
    public const STATUS_PAID = 'paid';

    protected $fillable = [
        'household_id',
        'fee_rate_id',
        'period',
        'amount',
        'paid_amount',
        'status',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_amount' => 'integer',
            'due_date' => 'date',
        ];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function feeRate(): BelongsTo
    {
        return $this->belongsTo(FeeRate::class, 'fee_rate_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class, 'invoice_id');
    }

    public function getRemainingAmountAttribute(): int
    {
        return max(0, (int) $this->amount - (int) $this->paid_amount);
    }
}

