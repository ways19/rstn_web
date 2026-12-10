<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisReferensi extends Model
{
    protected $table = 'jenis_referensi';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->slug) && !empty($model->nama)) {
                $slug = \Illuminate\Support\Str::slug($model->nama);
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

    public function referensi(): HasMany
    {
        return $this->hasMany(Referensi::class, 'jenis_referensi_id')->orderBy('order', 'asc');
    }

    public function activeReferensi(): HasMany
    {
        return $this->hasMany(Referensi::class, 'jenis_referensi_id')
            ->where('is_active', true)
            ->orderBy('order', 'asc');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order', 'asc');
    }
}
