<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Household extends Model
{
    public const OCCUPANCY_MENETAP = 'menetap';
    public const OCCUPANCY_KONTRAK = 'kontrak';

    protected $fillable = [
        'block',
        'house_number',
        'head_name',
        'phone',
        'occupancy_status',
        'family_members',
        'move_in_date',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'family_members' => 'integer',
            'move_in_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function tenancies(): HasMany
    {
        return $this->hasMany(Tenancy::class)->orderByDesc('start_date');
    }

    public function activeTenancy(): HasOne
    {
        return $this->hasOne(Tenancy::class)->whereIn('status', ['active', 'expiring'])->latestOfMany('start_date');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class)->orderBy('period');
    }

    public function cashTransactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class);
    }

    public function getAddressLabelAttribute(): string
    {
        return "Blok {$this->block} No. {$this->house_number}";
    }
}

