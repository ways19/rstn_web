<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GratificationReport extends Model
{
    protected $fillable = [
        'ticket_number',
        'recipient_name',
        'recipient_nik_nip',
        'recipient_birth_place',
        'recipient_birth_date',
        'recipient_address',
        'recipient_position',
        'receipt_location',
        'receipt_date',
        'gratification_type',
        'gratification_description',
        'estimated_value',
        'giver_name',
        'giver_address',
        'giver_institution',
        'relationship',
        'giving_reason',
        'chronology',
        'follow_up',
        'has_attachment',
        'attachment_note',
        'attachment_path',
        'status',
        'admin_notes',
        'handled_at',
    ];

    protected $casts = [
        'recipient_birth_date' => 'date',
        'receipt_date' => 'date',
        'has_attachment' => 'boolean',
        'handled_at' => 'datetime',
    ];

    public static function generateTicketNumber(): string
    {
        $prefix = 'UPG-' . now()->format('Ymd') . '-';
        do {
            $ticket = $prefix . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (self::where('ticket_number', $ticket)->exists());

        return $ticket;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'baru' => 'Baru',
            'verifikasi' => 'Diverifikasi',
            'ditindaklanjuti' => 'Ditindaklanjuti',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            default => ucfirst((string) $this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'baru' => 'bg-rose-100 text-rose-700',
            'verifikasi' => 'bg-amber-100 text-amber-700',
            'ditindaklanjuti' => 'bg-sky-100 text-sky-700',
            'selesai' => 'bg-emerald-100 text-emerald-700',
            'ditolak' => 'bg-slate-200 text-slate-600',
            default => 'bg-slate-100 text-slate-600',
        };
    }
}
