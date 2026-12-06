<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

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

    public function photos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('order')->orderBy('id');
    }

    public function coverImage(): string
    {
        if ($this->image_path) {
            return $this->image_path;
        }

        $first = $this->relationLoaded('photos') ? $this->photos->first() : $this->photos()->first();

        return $first?->image_path ?? '';
    }

    /**
     * Return all photos belonging to this activity, falling back to the legacy single image_path.
     *
     * @return Collection<int, object>
     */
    public function allPhotos(): Collection
    {
        $photos = $this->relationLoaded('photos') ? $this->photos : $this->photos()->get();

        if ($photos->isNotEmpty()) {
            return $photos;
        }

        if ($this->image_path) {
            return collect([(object) ['id' => null, 'image_path' => $this->image_path]]);
        }

        return collect();
    }

    public function localizedCaption(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->caption_en ? $this->caption_en : $this->caption_id;
    }
}

