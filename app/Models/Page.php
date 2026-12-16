<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'content',
        'file_attachment',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function accreditationCertificates(): HasMany
    {
        return $this->hasMany(AccreditationCertificate::class)
            ->latest();
    }

    public function diklatGuidelines(): HasMany
    {
        return $this->hasMany(DiklatGuideline::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function publicUrl(): string
    {
        return match ($this->slug) {
            'profil-ppid' => route('ppid.profile'),
            'sk-tim-ppid' => route('ppid.profile.team'),
            'struktur-ppid' => route('ppid.profile.structure'),
            'tugas-fungsi-ppid' => route('ppid.profile.duties'),
            'maklumat-pelayanan-informasi' => route('ppid.profile.statement'),
            'informasi-berkala' => route('ppid.information.periodic'),
            'informasi-serta-merta' => route('ppid.information.immediate'),
            'informasi-setiap-saat' => route('ppid.information.anytime'),
            'informasi-dikecualikan' => route('ppid.information.excluded'),
            'permintaan-informasi' => route('ppid.request.information'),
            'pengajuan-keberatan' => route('ppid.request.objection'),
            'lacak-permohonan' => route('ppid.request.track'),
            'statistik-permohonan-informasi' => route('ppid.request.statistics'),
            'rujukan-gawat-darurat' => route('information.emergency-referral'),
            'alur-pendaftaran' => route('information.registration-flow'),
            'tata-tertib-jam-berkunjung' => route('information.visiting-rules'),
            'tarif-rawat-inap' => route('information.inpatient-tariff'),
            'faq' => route('information.faq'),
            'indikator-mutu' => route('information.quality-indicators'),
            'zona-integritas' => route('information.zona-integritas'),
            'diklat' => route('information.training'),
            'pendidikan-pelatihan' => route('information.education'),
            'fasilitas' => route('information.facilities'),
            'akreditasi' => route('information.accreditation'),
            'dokumentasi' => route('information.documentation'),
            'pengaduan-online-pasien' => route('aduan.pengaduan.online.pasien'),
            'lapor-benturan-kepentingan' => route('aduan.lapor.benturan.kepentingan'),
            'whistle-blowing-system' => route('aduan.whistle.blowing.system'),
            'unit-pengendalian-gratifikasi' => route('aduan.upg'),
            'media/edukasi-kesehatan', 'edukasi-kesehatan' => route('media.education'),
            'media/galeri', 'galeri-foto-video' => route('media.gallery'),
            'media/perpustakaan', 'perpustakaan' => route('media.library'),
            default => route('pages.show', $this->slug),
        };
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->slug) && ! empty($model->title)) {
                $slug = Str::slug($model->title);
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
}
