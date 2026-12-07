<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'ticket_number', 'name', 'email', 'phone', 'category', 'subject', 'message',
        'attachment_path', 'status', 'reply'
    ];

    /**
     * URL publik untuk berkas lampiran pendukung.
     */
    public function getAttachmentUrlAttribute(): ?string
    {
        if (empty($this->attachment_path)) {
            return null;
        }

        if (str_starts_with($this->attachment_path, 'http://') || str_starts_with($this->attachment_path, 'https://')) {
            return $this->attachment_path;
        }

        $clean = ltrim($this->attachment_path, '/');
        if (str_starts_with($clean, 'storage/')) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }

    /**
     * Nama file lampiran.
     */
    public function getAttachmentFilenameAttribute(): ?string
    {
        if (empty($this->attachment_path)) {
            return null;
        }
        return basename($this->attachment_path);
    }

    /**
     * Apakah berkas berupa gambar/foto.
     */
    public function isAttachmentImage(): bool
    {
        if (empty($this->attachment_path)) {
            return false;
        }
        $ext = strtolower(pathinfo($this->attachment_path, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
    }

    /**
     * Apakah berkas berupa dokumen PDF.
     */
    public function isAttachmentPdf(): bool
    {
        if (empty($this->attachment_path)) {
            return false;
        }
        return strtolower(pathinfo($this->attachment_path, PATHINFO_EXTENSION)) === 'pdf';
    }
}