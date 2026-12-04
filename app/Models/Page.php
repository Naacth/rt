<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'title_id',
        'title_en',
        'body_id',
        'body_en',
        'meta_json',
        'image',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'meta_json' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function localizedTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->title_en ? $this->title_en : $this->title_id;
    }

    public function localizedBody(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->body_en ? $this->body_en : $this->body_id;
    }
}

