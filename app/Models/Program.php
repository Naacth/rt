<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Program extends Model
{
    protected $fillable = [
        'slug',
        'title_id',
        'title_en',
        'summary_id',
        'summary_en',
        'content_id',
        'content_en',
        'cover_image',
        'status',
        'is_featured',
        'started_at',
        'partner_id',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'started_at' => 'date',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $enField = "{$field}_en";
        $idField = "{$field}_id";

        return $locale === 'en' && ! empty($this->$enField) ? $this->$enField : $this->$idField;
    }
}

