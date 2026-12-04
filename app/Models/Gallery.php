<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'album',
        'image_path',
        'caption_id',
        'caption_en',
        'taken_at',
        'order',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'taken_at' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function localizedCaption(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->caption_en ? $this->caption_en : $this->caption_id;
    }
}

