<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speciality extends Model
{
    protected $fillable = ['name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /**
     * Daftar nama spesialisasi untuk dropdown: tabel master + spesialisasi
     * dokter yang sudah ada (mis. hasil sinkron SIMRS), tanpa duplikat.
     */
    public static function options(): array
    {
        $names = static::where('is_active', true)->pluck('name')
            ->merge(Doctor::whereNotNull('speciality')->where('speciality', '!=', '')->distinct()->pluck('speciality'))
            ->map(fn ($n) => trim($n))
            ->filter()
            ->unique(fn ($n) => mb_strtolower($n))
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return $names->all();
    }
}
