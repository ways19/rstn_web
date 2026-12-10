<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Service extends Model
{
    protected $fillable = [
        'parent_id', 'title', 'slug', 'category', 'show_in_slider_unggulan', 'show_in_slider_penawaran', 'tag', 'excerpt',
        'description', 'facilities', 'procedures', 'image_card', 'image', 'gallery', 'image_360', 'gallery_360', 'order', 'is_active'
    ];

    protected $casts = [
        'facilities' => 'array',
        'procedures' => 'array',
        'gallery' => 'array',
        'gallery_360' => 'array',
        'is_active' => 'boolean',
        'show_in_slider_unggulan' => 'boolean',
        'show_in_slider_penawaran' => 'boolean',
    ];

    /**
     * URL Foto preview kartu / poster.
     */
    public function getImageUrlAttribute(): string
    {
        $img = $this->image_card ?: $this->image;
        if (empty($img)) {
            return asset('logo.png');
        }
        if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://') || str_starts_with($img, '//')) {
            return $img;
        }

        $clean = ltrim($img, '/');
        if (str_starts_with($clean, 'storage/')) {
            return asset($clean);
        }

        if (file_exists(public_path($clean))) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }

    /**
     * URL rincian halaman layanan.
     */
    public function getDetailUrlAttribute(): string
    {
        return route('services.detail', $this->slug);
    }

    /**
     * Ambil seluruh foto galeri ruangan (foto biasa).
     *
     * @return array<int, string>
     */
    public function getGalleryPhotos(): array
    {
        $photos = [];
        if (! empty($this->image)) {
            $photos[] = trim($this->image);
        }
        if (! empty($this->gallery) && is_array($this->gallery)) {
            foreach ($this->gallery as $p) {
                if (! empty($p) && is_string($p)) {
                    $photos[] = trim($p);
                }
            }
        }
        if (empty($photos) && ! empty($this->image_card)) {
            $photos[] = trim($this->image_card);
        }
        return array_values(array_unique($photos));
    }

    /**
     * Ambil seluruh foto 360° Virtual Tour (mendukung multi-scene + backward-compatible dengan image_360).
     *
     * @return array<int, array{src: string, label: string}>
     */
    public function getPanoramaItems(): array
    {
        $items = [];
        $seen = [];

        if (! empty($this->gallery_360) && is_array($this->gallery_360)) {
            foreach ($this->gallery_360 as $entry) {
                $src = is_array($entry) ? trim((string) ($entry['src'] ?? '')) : trim((string) $entry);
                $label = is_array($entry) ? trim((string) ($entry['label'] ?? '')) : '';
                if ($src !== '' && ! in_array($src, $seen, true)) {
                    $items[] = [
                        'src' => $src,
                        'label' => $label,
                    ];
                    $seen[] = $src;
                }
            }
        }

        if (! empty($this->image_360) && is_string($this->image_360)) {
            $legacySrc = trim($this->image_360);
            if ($legacySrc !== '' && ! in_array($legacySrc, $seen, true)) {
                array_unshift($items, [
                    'src' => $legacySrc,
                    'label' => '',
                ]);
                $seen[] = $legacySrc;
            }
        }

        return array_values($items);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('order')->orderBy('id');
    }

    public function activeChildren(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('id');
    }

    public function offer(): HasOne
    {
        return $this->hasOne(Offer::class);
    }

    /**
     * Ambil dokter aktif yang sesuai dengan poliklinik/sub-layanan ini.
     */
    public function getMatchingDoctors(): Collection
    {
        $slugPoliMap = [
            'poli-mata' => 'Mata',
            'poli-jiwa' => 'Jiwa',
            'poli-orthopedi' => 'Orthopedi',
            'poli-tht-kl' => 'THT-KL',
            'poli-penyakit-dalam' => 'Penyakit Dalam',
            'poli-anak' => 'Anak',
            'poli-obgyn' => 'Obgyn',
            'poli-kebidanan-kandungan' => 'Obgyn',
            'poli-saraf' => 'Saraf',
            'poli-rehabilitasi-medik' => 'Rehabilitasi Medik',
            'poli-bedah' => 'Bedah',
            'poli-bedah-umum' => 'Bedah',
            'poli-jantung-dan-pembuluh-darah' => 'Jantung dan Pembuluh Darah',
            'poli-jantung-pembuluh-darah' => 'Jantung dan Pembuluh Darah',
            'poli-psikologi' => 'Psikologi',
            'poli-psikologi-klinis' => 'Psikologi',
            'poli-kulit-dan-kelamin' => 'Kulit Kelamin',
            'poli-kulit-kelamin' => 'Kulit Kelamin',
            'poli-gigi-bedah-mulut' => 'Gigi Bedah Mulut',
            'poli-gigi-orthodonti' => 'Gigi Orthodonti',
            'poli-paru' => 'Paru',
            'hemodialisa' => 'Hemodialisa',
            'radiologi' => 'Radiologi',
            'laboratorium' => 'Patologi Klinik',
        ];

        if (isset($slugPoliMap[$this->slug])) {
            return Doctor::where('is_active', true)
                ->where('poli', $slugPoliMap[$this->slug])
                ->orderBy('order')
                ->orderBy('name')
                ->get();
        }

        $titleLower = mb_strtolower($this->title);
        $cleanKeyword = trim(preg_replace('/^(poli|poliklinik|klinik)\s+/i', '', $this->title));

        $keywordMap = [
            'penyakit dalam' => ['Penyakit Dalam'],
            'anak' => ['Spesialis Anak', 'Anak'],
            'bedah' => ['Bedah'],
            'obgyn' => ['Obstetri', 'Kebidanan', 'Kandungan', 'Obgyn'],
            'kebidanan' => ['Obstetri', 'Kebidanan', 'Kandungan', 'Obgyn'],
            'kandungan' => ['Obstetri', 'Kebidanan', 'Kandungan', 'Obgyn'],
            'jantung' => ['Jantung'],
            'mata' => ['Spesialis Mata', 'Mata'],
            'saraf' => ['Saraf', 'Neurologi'],
            'tht' => ['THT', 'Telinga'],
            'orthopedi' => ['Orthopedi'],
            'paru' => ['Paru', 'Pulmonologi'],
            'kulit' => ['Kulit', 'Dermatologi'],
            'jiwa' => ['Jiwa', 'Psikiatri'],
            'rehabilitasi' => ['Rehabilitasi'],
            'orthodonti' => ['Orthodonti'],
            'gigi' => ['Gigi'],
            'psikologi' => ['Psikolog', 'Psikologi'],
        ];

        $keywords = [];
        foreach ($keywordMap as $key => $mapped) {
            if (str_contains($titleLower, $key)) {
                $keywords = array_merge($keywords, $mapped);
            }
        }

        if (empty($keywords) && mb_strlen($cleanKeyword) >= 3) {
            $keywords[] = $cleanKeyword;
        }

        if (empty($keywords)) {
            return new Collection();
        }

        return Doctor::where('is_active', true)
            ->where(function ($q) use ($keywords) {
                foreach ($keywords as $kw) {
                    $q->orWhere('speciality', 'like', '%' . $kw . '%')
                      ->orWhere('poli', 'like', '%' . $kw . '%');
                }
            })
            ->orderBy('order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Ikon dan Tema Visual untuk Poliklinik & Ruangan Rawat Inap
     */
    public function getTheme(): array
    {
        $poliThemes = [
            'poli-mata' => [
                'bg' => 'bg-sky-50 text-sky-600 border-sky-200/80 group-hover:bg-sky-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>'
            ],
            'poli-jiwa' => [
                'bg' => 'bg-lime-50 text-lime-700 border-lime-200/80 group-hover:bg-lime-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" x2="9.01" y1="9" y2="9"/><line x1="15" x2="15.01" y1="9" y2="9"/></svg>'
            ],
            'poli-orthopedi' => [
                'bg' => 'bg-indigo-50 text-indigo-600 border-indigo-200/80 group-hover:bg-indigo-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 10c.7-.7 1.69 0 2.5 0a2.5 2.5 0 1 0 0-5 .5.5 0 0 1-.5-.5 2.5 2.5 0 1 0-5 0c0 .81.7 1.8 0 2.5l-7 7c-.7.7-1.69 0-2.5 0a2.5 2.5 0 1 0 0 5c.28 0 .5.22.5.5a2.5 2.5 0 1 0 5 0c0-.81-.7-1.8 0-2.5Z"/></svg>'
            ],
            'poli-tht-kl' => [
                'bg' => 'bg-teal-50 text-teal-600 border-teal-200/80 group-hover:bg-[#007b83] group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8.5a6.5 6.5 0 1 1 13 0c0 6-6 6-6 10a3.5 3.5 0 1 1-7 0"/><path d="M15 8.5a2.5 2.5 0 0 0-5 0v1a2 2 0 1 0 4 0"/></svg>'
            ],
            'poli-penyakit-dalam' => [
                'bg' => 'bg-blue-50 text-blue-600 border-blue-200/80 group-hover:bg-blue-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 3v5a6 6 0 0 0 12 0V3"/><path d="M3 3h3"/><path d="M15 3h3"/><path d="M10.5 14v4a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3"/><circle cx="15.5" cy="12.5" r="2.5"/></svg>'
            ],
            'poli-anak' => [
                'bg' => 'bg-amber-50 text-amber-600 border-amber-200/80 group-hover:bg-amber-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h.01"/><path d="M15 12h.01"/><path d="M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"/><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1"/></svg>'
            ],
            'poli-obgyn' => [
                'bg' => 'bg-pink-50 text-pink-600 border-pink-200/80 group-hover:bg-pink-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3"/><path d="M9 11a4 4 0 0 0-4 4v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-5a4 4 0 0 0-4-4h-6z"/><path d="M12 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>'
            ],
            'poli-kebidanan-kandungan' => [
                'bg' => 'bg-pink-50 text-pink-600 border-pink-200/80 group-hover:bg-pink-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3"/><path d="M9 11a4 4 0 0 0-4 4v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-5a4 4 0 0 0-4-4h-6z"/><path d="M12 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>'
            ],
            'poli-saraf' => [
                'bg' => 'bg-purple-50 text-purple-600 border-purple-200/80 group-hover:bg-purple-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"/><path d="M12 5a3 3 0 1 1 5.997.125 4 4 0 0 1 2.526 5.77 4 4 0 0 1-.556 6.588A4 4 0 1 1 12 18Z"/><path d="M12 5v13"/><path d="M15.5 13a3.5 3.5 0 0 0-3.5-3.5"/><path d="M8.5 13A3.5 3.5 0 0 1 12 9.5"/></svg>'
            ],
            'poli-rehabilitasi-medik' => [
                'bg' => 'bg-yellow-50 text-yellow-700 border-yellow-200/80 group-hover:bg-yellow-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>'
            ],
            'poli-bedah' => [
                'bg' => 'bg-emerald-50 text-emerald-600 border-emerald-200/80 group-hover:bg-emerald-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m14 12-8.5 8.5a2.12 2.12 0 1 1-3-3L11 9"/><path d="M16 16l4-4"/><path d="m19 5 2 2-7.5 7.5-2-2L19 5z"/><path d="m15 3 6 6"/></svg>'
            ],
            'poli-bedah-umum' => [
                'bg' => 'bg-emerald-50 text-emerald-600 border-emerald-200/80 group-hover:bg-emerald-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m14 12-8.5 8.5a2.12 2.12 0 1 1-3-3L11 9"/><path d="M16 16l4-4"/><path d="m19 5 2 2-7.5 7.5-2-2L19 5z"/><path d="m15 3 6 6"/></svg>'
            ],
            'poli-jantung-dan-pembuluh-darah' => [
                'bg' => 'bg-rose-50 text-rose-600 border-rose-200/80 group-hover:bg-rose-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l1.5-3 2 6 1.5-3h4.28"/></svg>'
            ],
            'poli-jantung-pembuluh-darah' => [
                'bg' => 'bg-rose-50 text-rose-600 border-rose-200/80 group-hover:bg-rose-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l1.5-3 2 6 1.5-3h4.28"/></svg>'
            ],
            'poli-psikologi' => [
                'bg' => 'bg-fuchsia-50 text-fuchsia-600 border-fuchsia-200/80 group-hover:bg-fuchsia-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M12 8c.6-1 2-1 2.6-.2.7.9.7 2.2 0 3.1L12 13.5l-2.6-2.6c-.7-.9-.7-2.2 0-3.1.6-.8 2-.8 2.6.2Z"/></svg>'
            ],
            'poli-psikologi-klinis' => [
                'bg' => 'bg-fuchsia-50 text-fuchsia-600 border-fuchsia-200/80 group-hover:bg-fuchsia-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M12 8c.6-1 2-1 2.6-.2.7.9.7 2.2 0 3.1L12 13.5l-2.6-2.6c-.7-.9-.7-2.2 0-3.1.6-.8 2-.8 2.6.2Z"/></svg>'
            ],
            'poli-kulit-dan-kelamin' => [
                'bg' => 'bg-orange-50 text-orange-600 border-orange-200/80 group-hover:bg-orange-500 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/><path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/></svg>'
            ],
            'poli-kulit-kelamin' => [
                'bg' => 'bg-orange-50 text-orange-600 border-orange-200/80 group-hover:bg-orange-500 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/><path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/></svg>'
            ],
            'poli-gigi-bedah-mulut' => [
                'bg' => 'bg-blue-50 text-blue-600 border-blue-200/80 group-hover:bg-blue-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 4c-2.5 0-4 2-4 4.5 0 3 1.5 6 3 9.5.7 1.5 1.5 2 2.5 2s1.5-.7 2-2.5c.3-1 .7-2 1.5-2s1.2 1 1.5 2c.5 1.8 1 2.5 2 2.5s1.8-.5 2.5-2c1.5-3.5 3-6.5 3-9.5C21 6 19.5 4 17 4c-2 0-3.5 1.2-5 2-1.5-.8-3-2-5-2Z"/><path d="m15 11 3 3"/></svg>'
            ],
            'poli-gigi-orthodonti' => [
                'bg' => 'bg-cyan-50 text-cyan-600 border-cyan-200/80 group-hover:bg-cyan-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 4c-2.5 0-4 2-4 4.5 0 3 1.5 6 3 9.5.7 1.5 1.5 2 2.5 2s1.5-.7 2-2.5c.3-1 .7-2 1.5-2s1.2 1 1.5 2c.5 1.8 1 2.5 2 2.5s1.8-.5 2.5-2c1.5-3.5 3-6.5 3-9.5C21 6 19.5 4 17 4c-2 0-3.5 1.2-5 2-1.5-.8-3-2-5-2Z"/><line x1="6" y1="11" x2="18" y2="11"/><circle cx="9" cy="11" r="1.5" fill="currentColor"/><circle cx="15" cy="11" r="1.5" fill="currentColor"/></svg>'
            ],
            'poli-paru' => [
                'bg' => 'bg-teal-50 text-teal-700 border-teal-200/80 group-hover:bg-teal-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v7"/><path d="M7.5 9c-.5 0-1 .2-1.4.5C4.8 10.6 4 12.3 4 15c0 3.3 2.5 6 6 6 1.1 0 1.9-.4 2-.9V9Z"/><path d="M16.5 9c.5 0 1 .2 1.4.5 1.3 1.1 2.1 2.8 2.1 5.5 0 3.3-2.5 6-6 6-1.1 0-1.9-.4-2-.9V9Z"/></svg>'
            ],
        ];

        $roomThemes = [
            'ruang-rajawali' => [
                'bg' => 'bg-amber-50 text-amber-600 border-amber-200/80 group-hover:bg-amber-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14"/></svg>'
            ],
            'ruang-cendrawasih' => [
                'bg' => 'bg-teal-50 text-teal-600 border-teal-200/80 group-hover:bg-[#007b83] group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'
            ],
            'ruang-kolibri' => [
                'bg' => 'bg-blue-50 text-blue-600 border-blue-200/80 group-hover:bg-blue-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'
            ],
            'ruang-jalak' => [
                'bg' => 'bg-sky-50 text-sky-600 border-sky-200/80 group-hover:bg-sky-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'
            ],
            'ruang-gelatik' => [
                'bg' => 'bg-emerald-50 text-emerald-600 border-emerald-200/80 group-hover:bg-emerald-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'
            ],
            'ruang-kenari' => [
                'bg' => 'bg-pink-50 text-pink-600 border-pink-200/80 group-hover:bg-pink-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3"/><path d="M9 11a4 4 0 0 0-4 4v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-5a4 4 0 0 0-4-4h-6z"/><path d="M12 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>'
            ],
            'ruang-kasuari' => [
                'bg' => 'bg-indigo-50 text-indigo-600 border-indigo-200/80 group-hover:bg-indigo-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>'
            ],
            'ruang-perinatologi' => [
                'bg' => 'bg-rose-50 text-rose-600 border-rose-200/80 group-hover:bg-rose-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h.01"/><path d="M15 12h.01"/><path d="M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"/><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1"/></svg>'
            ],
            'ruang-icu' => [
                'bg' => 'bg-red-50 text-red-600 border-red-200/80 group-hover:bg-red-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>'
            ],
            'ruang-nuri' => [
                'bg' => 'bg-amber-50 text-amber-600 border-amber-200/80 group-hover:bg-amber-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'
            ],
        ];

        if (isset($poliThemes[$this->slug])) {
            return $poliThemes[$this->slug];
        }

        if (isset($roomThemes[$this->slug])) {
            return $roomThemes[$this->slug];
        }

        if ($this->category === 'rawat-inap' || ($this->parent && $this->parent->slug === 'rawat-inap')) {
            return [
                'bg' => 'bg-blue-50 text-blue-600 border-blue-200/80 group-hover:bg-blue-600 group-hover:text-white',
                'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>'
            ];
        }

        return [
            'bg' => 'bg-teal-50 text-[#007b83] border-teal-200/80 group-hover:bg-[#007b83] group-hover:text-white',
            'svg' => '<svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 3v5a6 6 0 0 0 12 0V3"/><path d="M3 3h3"/><path d="M15 3h3"/><path d="M10.5 14v4a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3"/><circle cx="15.5" cy="12.5" r="2.5"/></svg>'
        ];
    }

    /**
     * Alur dan prosedur standar pelayanan RSUD.
     */
    public static function defaultProcedures(): array
    {
        return [
            'Pasien melakukan pendaftaran mandiri secara online melalui aplikasi SAPA RSTN atau loket pendaftaran di rumah sakit.',
            'Melakukan verifikasi berkas administrasi (BPJS Kesehatan, Asuransi Lain, atau Pasien Umum).',
            'Pemeriksaan tanda-tanda vital oleh perawat poliklinik atau triase darurat.',
            'Konsultasi, pemeriksaan fisik, atau tindakan medis oleh Dokter Penanggung Jawab Pelayanan (DPJP).',
            'Pelayanan resep obat di Instalasi Farmasi dan penyelesaian administrasi kepulangan / tindak lanjut rujukan.',
        ];
    }

    /**
     * Katalog deskripsi default fasilitas / tindakan medis pelayanan.
     */
    public static function defaultFacilityDescriptions(): array
    {
        return [
            // IGD (Gawat Darurat)
            'ruang resusitasi bedah & non-bedah' => 'Penanganan kegawatdaruratan kritis henti jantung, henti napas, dan syok berat dengan peralatan monitoring & defibrilator canggih.',
            'ambulans emergency siaga' => 'Armada ambulans medis lengkap dengan peralatan transfer pasien darurat dan rujukan siaga 24 jam nonstop.',
            'pemeriksaan ekg & defibrilator' => 'Pemeriksaan rekam jantung instan dan defibrilator kejut jantung darurat untuk deteksi dan penanganan aritmia letal.',
            'farmasi & lab darurat terpadu' => 'Layanan pemeriksaan darah CITO dan peresepan obat kedaruratan terpadu 24 jam untuk kecepatan tindakan medis.',
            'ruang triase emergency 24 jam' => 'Pemilahan cepat derajat kegawatan pasien (Merah, Kuning, Hijau) untuk prioritas penanganan medis seketika.',
            'ruang tindakan bedah & non-bedah' => 'Tindakan bedah minor, penjahitan luka trauma kecelakaan, reposisi fraktur darurat, dan perawatan luka akut.',
            'ruang observasi darurat' => 'Pemantauan intensif tanda-tanda vital dan respon terapi sebelum pasien dialihkan ke Rawat Inap/ICU atau dipulangkan.',

            // Rawat Inap
            'ruang vvip & vip' => 'Kamar perawatan privat eksklusif dengan fasilitas penunggu lengkap, sofa bed, dan AC untuk kenyamanan maksimal.',
            'ruang perawatan anak' => 'Ruang rawat inap khusus anak ramah pediatrik dengan pendampingan perawat anak yang hangat dan bersahabat.',
            'ruang isolasi tekanan negatif' => 'Kamar isolasi khusus penyakit infeksi menular berstandar airborne precaution dan filtrasi HEPA.',
            'nurse call di setiap ranjang' => 'Sistem pemanggil perawat terintegrasi 24 jam di samping tempat tidur pasien untuk respon darurat seketika.',

            // Poli Mata
            'pemeriksaan refraksi & ketajaman penglihatan' => 'Koreksi tajam penglihatan untuk mata minus, plus, dan silinder dengan Autorefraktometer digital.',
            'uji refraksi & kacamata' => 'Koreksi tajam penglihatan untuk mata minus, plus, dan silinder dengan Autorefraktometer digital.',
            'skrining & konsultasi katarak' => 'Evaluasi kekeruhan lensa mata, persiapan bedah mikro fakoemulsifikasi, dan kontrol pasca-operasi.',
            'skrining & bedah katarak' => 'Evaluasi kekeruhan lensa mata, persiapan bedah mikro fakoemulsifikasi, dan kontrol pasca-operasi.',
            'pemeriksaan tekanan bola mata (glaukoma)' => 'Pengukuran tekanan intraokular dengan tonometer non-kontak guna mencegah risiko kerusakan saraf.',
            'skrining glaukoma' => 'Pengukuran tekanan intraokular dengan tonometer non-kontak guna mencegah risiko kerusakan saraf.',
            'penanganan infeksi & gangguan mata' => 'Penanganan konjungtivitis, mata kering, bintitan, dan iritasi kornea dengan Slit Lamp Biomicroscope.',
            'infeksi & alergi mata' => 'Penanganan konjungtivitis, mata kering, bintitan, dan iritasi kornea dengan Slit Lamp Biomicroscope.',

            // Poli Jiwa
            'konsultasi dokter spesialis kedokteran jiwa (psikiater)' => 'Konsultasi komprehensif, evaluasi status mental, serta perencanaan terapi medis yang aman dan terpercaya.',
            'penanganan kecemasan, depresi & gangguan tidur' => 'Diagnosis dan tata laksana gangguan mood, serangan panik, kecemasan berlebih, dan insomnia.',
            'psikoterapi & konseling medis' => 'Sesi konseling terapeutik suportif dengan pendekatan psikodinamik dan kognitif perilaku.',
            'pemeriksaan & surat keterangan kesehatan jiwa' => 'Pemeriksaan MMPI/psikometri untuk keperluan studi, kerja, maupun asesmen resmi kedinasan.',

            // Poli Orthopedi
            'konsultasi dokter spesialis orthopedi & traumatologi' => 'Pemeriksaan menyeluruh pada sistem rangka, sendi, ligamen, dan tendon oleh dokter spesialis.',
            'penanganan cedera tulang & sendi' => 'Penatalaksanaan dislokasi, fraktur, sprain, dan trauma fisik dengan penanganan reposisi atau pembedahan.',
            'kontrol pasca operasi patah tulang' => 'Pemantauan penyatuan tulang (union), pelepasan implan/pen, dan program rehabilitasi fisik.',
            'evaluasi nyeri lutut & tulang belakang' => 'Diagnosis osteoartritis, saraf terjepit (HNP), dan terapi pereda nyeri sendi regeneratif.',

            // Poli THT-KL
            'konsultasi dokter spesialis tht-kl' => 'Pemeriksaan menyeluruh area telinga, hidung, tenggorok, serta kepala dan leher.',
            'pemeriksaan telinga, hidung & tenggorok' => 'Evaluasi endoskopi THT untuk visualisasi saluran pendengaran, rongga hidung, dan pita suara.',
            'tindakan pembersihan telinga & benda asing' => 'Ekstraksi serumen (kotoran telinga) dan ekstraksi corpus alienum secara higienis dan aman.',
            'penanganan sinusitis, rhinitis & amandel' => 'Tata laksana medikamentosa dan tindakan kuratif untuk infeksi sinus, alergi hidung, dan tonsilitis.',

            // Poli Penyakit Dalam
            'konsultasi dokter spesialis penyakit dalam' => 'Pemeriksaan komprehensif penyakit sistemik organ dalam dewasa oleh dokter spesialis.',
            'manajemen diabetes melitus & tiroid' => 'Pengendalian kadar gula darah, pencegahan komplikasi diabetes, dan terapi kelenjar tiroid.',
            'penanganan hipertensi & gangguan ginjal' => 'Pemantauan tekanan darah resisten, pencegahan komplikasi ginjal, dan tata laksana nefropati.',
            'pemeriksaan & terapi gangguan saluran cerna' => 'Penanganan dispepsia kronis, GERD, gastritis, tukak lambung, hingga masalah liver.',
            'skrining penyakit kronis & metabolik' => 'Evaluasi profil lipid (kolesterol), asam urat, sindrom metabolik, dan pencegahan kardiovaskular.',

            // Bedah Sentral (IBS)
            'kamar operasi modular' => 'Ruang operasi higienis berstandar aliran udara steril Laminar Air Flow dan pintu hermetik modern.',
            'c-arm fluoroscopy' => 'Pencitraan rontgen real-time selama prosedur bedah orthopedi dan urologi presisi tinggi.',
            'laparoscopy tower' => 'Teknologi bedah invasif minimal dengan luka sayatan kecil, pemulihan lebih cepat, dan minim nyeri.',
            'recovery room terintegrasi' => 'Ruang pemulihan pasca anestesi dilengkapi monitor tanda vital intensif dan tenaga anestesi siaga.',

            // Radiologi
            'ct-scan 64 slices' => 'Pemeriksaan tomografi terkomputasi resolusi tinggi untuk visualisasi detail kepala, dada, abdomen, dan pembuluh darah.',
            'digital x-ray (dr)' => 'Foto rontgen digital instan dengan paparan radiasi minimal dan hasil ketajaman diagnostik tinggi.',
            'usg 4d doppler' => 'Ultrasonografi resolusi tinggi untuk pemeriksaan kehamilan, abdomen, dan evaluasi aliran vaskular.',
            'dental panoramic' => 'Foto rontgen seluruh rahang dan gigi geligi untuk evaluasi impaksi, ortodonti, dan bedah mulut.',

            // Laboratorium
            'auto hematology analyzer' => 'Pemeriksaan darah rutin dan lengkap otomatis dalam hitungan menit dengan akurasi terstandarisasi.',
            'automated clinical chemistry' => 'Analisis fungsi hati, ginjal, gula darah, dan profil lipid secara otomatis dan cepat.',
            'imunologi & serologi' => 'Pemeriksaan antibodi, antigen, penanda infeksi (HBsAg, HIV, DBD), dan fungsi tiroid.',
            'bank darah rumah sakit (bdrs)' => 'Penyediaan dan uji silang serasi (crossmatch) kantong darah transfusi yang aman dan higienis 24 jam.',

            // Hemodialisa
            'mesin hemodialisa modern' => 'Unit cuci darah mutakhir dengan pengawasan ketat dokter spesialis nefrologi dan perawat mahir HD.',
            'kamar nyaman tv & ac' => 'Ruangan tindakan yang sejuk, tenang, dan higienis demi kenyamanan pasien selama sesi dialisis berlangsung.',
            'water treatment ro berstandar' => 'Pengolahan air dialisis sistem Reverse Osmosis ganda berstandar mutu mikrobiologi internasional.',
            'konsultasi nutrisi ginjal' => 'Pendampingan pola makan dan asupan cairan khusus pasien gagal ginjal kronik oleh dietisien klinis.',

            // Farmasi
            'pelayanan resep digital' => 'Integrasi peresepan elektronik langsung dari ruang periksa dokter untuk memangkas waktu tunggu obat.',
            'konseling edukasi obat (pio)' => 'Pelayanan informasi obat tatap muka oleh apoteker klinis mengenai aturan pakai dan efek samping.',
            'penyimpanan rantai dingin' => 'Kulkas farmasi khusus pemantau suhu otomatis untuk menjaga potensi vaksin dan obat biologis.',
            'apotek 24 jam' => 'Layanan penebusan resep obat rawat jalan, rawat inap, dan darurat IGD selama 24 jam tanpa henti.',

            // MCU
            'paket mcu eksekutif & dasar' => 'Pemeriksaan kesehatan menyeluruh berkala untuk deteksi dini risiko penyakit kardiovaskular dan degeneratif.',
            'surat keterangan sehat jasmani & rohani' => 'Penerbitan surat keterangan kesehatan resmi untuk keperluan rekrutmen CPNS, BUMN, dan institusi pendidikan.',
            'tes bebas narkoba (napza)' => 'Pemeriksaan skrining urine multi-parameter untuk deteksi zat adiktif dan narkotika resmi berlegalisir.',
            'pemeriksaan ekg, rontgen & laboratorium lengkap' => 'Pemeriksaan penunjang terpadu dalam satu atap yang efisien dan nyaman bagi peserta MCU.',

            // Gizi
            'konseling gizi & diet rawat jalan' => 'Konsultasi personal perencanaan pola makan sehat bersama nutrisionis profesional.',
            'asuhan nutrisi pasien rawat inap' => 'Penilaian status gizi dan penyusunan diet terapeutik spesifik untuk mempercepat penyembuhan pasien.',
            'program diet khusus (dm, ginjal, jantung)' => 'Menu makanan klinis yang dihitung cermat kandungan kalori, garam, dan nutrisinya.',
            'dapur nutrisi higienis berstandar kars' => 'Pengolahan dan penyajian makanan pasien dengan standar sanitasi tinggi dan jaminan keamanan pangan.',
        ];
    }

    /**
     * Ambil fasilitas dalam bentuk array objek terstruktur: [{ title: '', description: '' }]
     */
    public function getStructuredFacilities(): array
    {
        $raw = $this->facilities;
        if (empty($raw) || ! is_array($raw)) {
            return [];
        }

        $defaultDescriptions = self::defaultFacilityDescriptions();
        $result = [];

        foreach ($raw as $item) {
            if (is_array($item)) {
                $title = trim($item['title'] ?? ($item['name'] ?? ''));
                $desc = trim($item['description'] ?? ($item['desc'] ?? ''));
            } elseif (is_string($item)) {
                if (str_contains($item, ':')) {
                    [$t, $d] = explode(':', $item, 2);
                    $title = trim($t);
                    $desc = trim($d);
                } elseif (str_contains($item, ' - ') && mb_strlen($item) > 40) {
                    [$t, $d] = explode(' - ', $item, 2);
                    $title = trim($t);
                    $desc = trim($d);
                } else {
                    $title = trim($item);
                    $desc = '';
                }
            } else {
                continue;
            }

            if ($title === '') {
                continue;
            }

            if ($desc === '') {
                $key = mb_strtolower($title);
                $desc = $defaultDescriptions[$key] ?? '';
            }

            $result[] = [
                'title' => $title,
                'description' => $desc,
            ];
        }

        return $result;
    }
}