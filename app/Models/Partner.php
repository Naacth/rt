<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    protected $fillable = ['name', 'logo', 'website', 'description', 'description_en'];

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function localizedDescription(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->description_en ? $this->description_en : $this->description;
    }
}

