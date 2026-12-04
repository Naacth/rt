<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashCategory extends Model
{
    protected $fillable = [
        'type',
        'name',
        'is_iuran',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_iuran' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function feeRates(): HasMany
    {
        return $this->hasMany(FeeRate::class, 'category_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class, 'category_id');
    }
}

