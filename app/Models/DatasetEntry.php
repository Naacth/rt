<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatasetEntry extends Model
{
    protected $fillable = [
        'dataset_id',
        'measured_at',
        'value',
        'location',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'measured_at' => 'date',
            'value' => 'decimal:2',
        ];
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }
}

