<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'excerpt',
        'content', 'image', 'event_date', 'published_at', 'views', 'is_published',
    ];

    protected $casts = [
        'event_date' => 'date',
        'published_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function getDateAttribute(): string
    {
        return $this->published_at ? $this->published_at->translatedFormat('d M Y') : '';
    }

    public function getUrlAttribute(): string
    {
        $isEdu = stripos($this->category, 'Artikel') !== false
            || stripos($this->category, 'Edukasi') !== false;

        if ($isEdu) {
            return route('education.detail', $this->slug);
        }

        return route('news.detail', $this->slug);
    }

    public static function formatImageUrl(?string $value): ?string
    {
        if (! $value) {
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
        if (! $value) {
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

        return asset('storage/'.$cleanPath);
    }
}
