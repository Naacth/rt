<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tenancy extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_EXPIRING = 'expiring';
    public const STATUS_ENDED = 'ended';

    protected $fillable = [
        'household_id',
        'tenant_name',
        'tenant_phone',
        'owner_name',
        'owner_phone',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        if (! $this->end_date || $this->status === self::STATUS_ENDED) {
            return false;
        }

        return $this->end_date->isFuture() && now()->diffInDays($this->end_date, false) <= $days;
    }

    public function refreshComputedStatus(): string
    {
        if (! $this->end_date) {
            return $this->status === self::STATUS_ENDED ? self::STATUS_ENDED : self::STATUS_ACTIVE;
        }

        if ($this->end_date->isPast()) {
            return self::STATUS_ENDED;
        }

        if (now()->diffInDays($this->end_date, false) <= 30) {
            return self::STATUS_EXPIRING;
        }

        return self::STATUS_ACTIVE;
    }
}

