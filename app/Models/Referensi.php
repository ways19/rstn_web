<?php

namespace App\Models;

use App\Support\CmsHtmlSanitizer;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referensi extends Model
{
    protected $table = 'referensi';

    protected $fillable = [
        'jenis_referensi_id',
        'page_id',
        'nama',
        'slug',
        'link_url',
        'icon',
        'ringkasan',
        'konten',
        'metadata',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'metadata' => 'array',
    ];

    protected function konten(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => app(CmsHtmlSanitizer::class)->sanitize($value === null ? null : (string) $value),
        );
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->slug) && !empty($model->nama)) {
                $slug = \Illuminate\Support\Str::slug($model->nama);
                $originalSlug = $slug;
                $counter = 1;
                while (static::where('jenis_referensi_id', $model->jenis_referensi_id)->where('slug', $slug)->exists()) {
                    $slug = "{$originalSlug}-{$counter}";
                    $counter++;
                }
                $model->slug = $slug;
            }
        });
    }

    public function jenisReferensi(): BelongsTo
    {
        return $this->belongsTo(JenisReferensi::class, 'jenis_referensi_id');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'page_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order', 'asc');
    }
}
