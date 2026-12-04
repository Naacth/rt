<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashTransaction extends Model
{
    public const TYPE_INCOME = 'income';
    public const TYPE_EXPENSE = 'expense';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'type',
        'category_id',
        'household_id',
        'invoice_id',
        'amount',
        'trx_date',
        'method',
        'recipient',
        'description',
        'receipt_path',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'reversed_of_id',
        'period',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'trx_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CashCategory::class, 'category_id');
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function reversedOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversed_of_id');
    }

    public function reversals(): HasMany
    {
        return $this->hasMany(self::class, 'reversed_of_id');
    }
}

