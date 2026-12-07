<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiPutriArchive extends Model
{
    public const DEFAULT_CATEGORIES = [
        'SPO',
        'Peraturan Direktur',
        'SK Direktur',
        'Peraturan Bupati',
    ];

    protected $table = 'si_putri_archives';

    protected $fillable = [
        'document_number',
        'title',
        'category',
        'unit',
        'year',
        'published_date',
        'description',
        'file_path',
        'external_url',
        'views',
        'downloads',
        'is_active',
    ];

    protected $casts = [
        'published_date' => 'date',
        'year' => 'integer',
        'views' => 'integer',
        'downloads' => 'integer',
        'is_active' => 'boolean',
    ];

    public function hasDocument(): bool
    {
        return ! empty($this->file_path) || ! empty($this->external_url);
    }

    public function hasLocalFile(): bool
    {
        return ! empty($this->file_path) && Storage::disk('public')->exists($this->file_path);
    }

    public function getEmbedPreviewUrlAttribute(): ?string
    {
        if ($this->hasLocalFile()) {
            return route('siputri.preview', $this);
        }

        if (! empty($this->external_url)) {
            if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $this->external_url, $m)) {
                return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
            }

            return $this->external_url;
        }

        return null;
    }

    public function getDirectDownloadUrlAttribute(): ?string
    {
        if ($this->hasLocalFile()) {
            return route('siputri.download', $this);
        }

        if (! empty($this->external_url)) {
            if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $this->external_url, $m)) {
                return 'https://drive.google.com/uc?export=download&id=' . $m[1];
            }

            return $this->external_url;
        }

        return null;
    }
}
