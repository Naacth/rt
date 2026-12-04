<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dataset extends Model
{
    protected $fillable = [
        'slug',
        'name_id',
        'name_en',
        'unit',
        'description',
        'description_en',
    ];

    public function entries(): HasMany
    {
        return $this->hasMany(DatasetEntry::class)->orderBy('measured_at');
    }

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->name_en ? $this->name_en : $this->name_id;
    }

    public function localizedDescription(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->description_en ? $this->description_en : $this->description;
    }
}

