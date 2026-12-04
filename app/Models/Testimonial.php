<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'role',
        'content_id',
        'content_en',
        'photo',
        'rating',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'rating' => 'integer',
        ];
    }

    public function localizedContent(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->content_en ? $this->content_en : $this->content_id;
    }
}

