<?php

namespace App\Models;

use App\Support\CmsHtmlSanitizer;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Offer extends Model
{
    protected $fillable = [
        'service_id',
        'title',
        'slug',
        'badge',
        'image',
        'excerpt',
        'description',
        'cta_text',
        'cta_url',
        'order',
        'is_active',
    ];

    public function service(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected function description(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => app(CmsHtmlSanitizer::class)->sanitize($value === null ? null : (string) $value),
        );
    }

    protected static function booted(): void
    {
        static::saving(function (Offer $offer) {
            if (empty($offer->slug) || ($offer->isDirty('title') && ! $offer->isDirty('slug'))) {
                $baseSlug = Str::slug($offer->title);
                $slug = $baseSlug;
                $count = 1;
                while (static::where('slug', $slug)->where('id', '!=', $offer->id)->exists()) {
                    $slug = $baseSlug . '-' . (++$count);
                }
                $offer->slug = $slug;
            }
        });
    }

    public function getImageUrlAttribute(): string
    {
        $value = $this->image;
        if (empty($value)) {
            return asset('logo.png');
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '//')) {
            return $value;
        }

        $clean = ltrim($value, '/');
        if (str_starts_with($clean, 'storage/')) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }

    public function getUrlAttribute(): string
    {
        return !empty($this->cta_url) ? $this->cta_url : route('offers.show', $this->slug);
    }
}