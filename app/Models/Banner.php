<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'description', 'image',
        'cta_text', 'cta_link', 'cta_text2', 'cta_link2',
        'order', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function formatImageUrl(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        // Konversi otomatis link Google Drive ke direct thumbnail/image URL
        if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $value, $matches)) {
            return "https://drive.google.com/thumbnail?id={$matches[1]}&sz=w1600";
        }

        return $value;
    }

    public function getImageAttribute($value): ?string
    {
        if (!$value) {
            return null;
        }

        if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $value, $matches)) {
            return "https://drive.google.com/thumbnail?id={$matches[1]}&sz=w1600";
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '//')) {
            return $value;
        }

        $cleanPath = ltrim($value, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        }

        return asset('storage/' . $cleanPath);
    }

    public function getBgAttribute()
    {
        return $this->image;
    }

    public function getDescAttribute()
    {
        return $this->description;
    }

    public function getCtaTextAttribute($value)
    {
        return $value ?: 'Pendaftaran Online';
    }

    public function getCtaLinkAttribute($value)
    {
        return $value ?: '/pendaftaran-online';
    }

    public function getCtaText2Attribute($value)
    {
        return $value ?: 'Dokter';
    }

    public function getCtaLink2Attribute($value)
    {
        return $value ?: '/dokter';
    }
}