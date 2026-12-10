<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConflictOfInterest extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'report_type',
        'is_anonymous',
        'reporter_name',
        'reporter_type',
        'reporter_nip_nik',
        'reporter_unit',
        'reporter_phone',
        'reporter_email',
        'reported_party_name',
        'reported_party_position',
        'category',
        'incident_date',
        'incident_location',
        'chronology',
        'proposed_handling',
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
     * Label status bahasa Indonesia yang rapi & berbobot
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'baru' => 'Baru Masuk',
            'verifikasi' => 'Verifikasi SPI',
            'ditindaklanjuti' => 'Pemeriksaan / Tindak Lanjut',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak / Gugur',
            default => ucfirst($this->status),
        };
    }

    /**
     * Label tipe pengajuan
     */
    public function getReportTypeLabelAttribute(): string
    {
        return match ($this->report_type) {
            'deklarasi' => 'Deklarasi Pegawai (Internal)',
            'laporan' => 'Laporan Benturan Kepentingan (Publik/Eksternal)',
            default => ucfirst($this->report_type),
        };
    }
}
