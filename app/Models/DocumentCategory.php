<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentCategory extends Model
{
    protected $fillable = ['name', 'name_en', 'slug', 'order'];

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'category_id')->orderBy('order')->orderByDesc('published_at');
    }

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->name_en ? $this->name_en : $this->name;
    }
}

