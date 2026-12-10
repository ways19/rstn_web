<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UpgDocument extends Model
{
    protected $fillable = [
        'category_slug',
        'title',
        'document_number',
        'year',
        'description',
        'file_path',
        'external_url',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'year' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getEmbedPreviewUrlAttribute(): ?string
    {
        if ($this->file_path) {
            return route('aduan.upg.document.preview', $this);
        }

        if ($this->external_url) {
            // Convert Google Drive file URL to embeddable preview URL
            if (preg_match('#drive\.google\.com/file/d/([a-zA-Z0-9_-]+)#', $this->external_url, $m)) {
                return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
            }
            return $this->external_url;
        }

        return null;
    }

    public function getDownloadLinkAttribute(): ?string
    {
        if ($this->file_path) {
            return route('aduan.upg.document.download', $this);
        }

        return $this->external_url ?: null;
    }
}
