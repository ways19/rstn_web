<?php

namespace App\Models;

use App\Support\CmsHtmlSanitizer;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'content',
        'file_attachment',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected function content(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => app(CmsHtmlSanitizer::class)->sanitize($value === null ? null : (string) $value),
        );
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->slug) && !empty($model->title)) {
                $slug = \Illuminate\Support\Str::slug($model->title);
                $originalSlug = $slug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$originalSlug}-{$counter}";
                    $counter++;
                }
                $model->slug = $slug;
            }
        });
    }
}
