<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashPeriod extends Model
{
    protected $fillable = [
        'period',
        'opening_balance',
        'closing_balance',
        'locked_at',
        'locked_by',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'integer',
            'closing_balance' => 'integer',
            'locked_at' => 'datetime',
        ];
    }

    public function locker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function isLocked(): bool
    {
        return $this->locked_at !== null;
    }
}

