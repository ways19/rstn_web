<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class WhistleblowingReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'is_anonymous',
        'reporter_name',
        'reporter_contact',
        'category',
        'incident_date',
        'reported_party',
        'incident_location',
        'chronology',
        'attachment_path',
        'status',
        'spi_notes',
        'handled_by',
        'handled_at',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'incident_date' => 'date',
        'handled_at' => 'datetime',
    ];

    /**
     * Scope untuk filter status
     */
    public function scopeStatus($query, $status)
    {
        if ($status && in_array($status, ['baru', 'verifikasi', 'ditindaklanjuti', 'selesai', 'ditolak'])) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Label status bahasa Indonesia
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'baru' => 'Baru Masuk',
            'verifikasi' => 'Verifikasi SPI',
            'ditindaklanjuti' => 'Dalam Investigasi',
            'selesai' => 'Selesai Ditindaklanjuti',
            'ditolak' => 'Ditolak / Tidak Cukup Bukti',
            default => ucfirst($this->status),
        };
    }

    /**
     * Badge CSS class untuk status
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'baru' => 'bg-rose-50 text-rose-700 border-rose-200',
            'verifikasi' => 'bg-amber-50 text-amber-700 border-amber-200',
            'ditindaklanjuti' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'ditolak' => 'bg-slate-100 text-slate-700 border-slate-200',
            default => 'bg-slate-50 text-slate-600 border-slate-200',
        };
    }

    /**
     * URL lampiran
     */
    public function getAttachmentUrlAttribute(): ?string
    {
        if (!$this->attachment_path) {
            return null;
        }
        return Storage::disk('public')->url($this->attachment_path);
    }

    /**
     * Nama file lampiran
     */
    public function getAttachmentNameAttribute(): ?string
    {
        if (!$this->attachment_path) {
            return null;
        }
        return basename($this->attachment_path);
    }
}
