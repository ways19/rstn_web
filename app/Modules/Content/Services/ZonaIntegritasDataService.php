<?php

namespace App\Modules\Content\Services;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ZonaIntegritasDataService
{
    public const SETTING_KEY = 'zona_integritas_structured_json';

    public static function defaults(): array
    {
        return [
            'intro_title' => 'Zona Integritas',
            'intro_desc' => 'RSUD R.A.A. Tjokronegoro berkomitmen mewujudkan Zona Integritas menuju WBK dan WBBM.',
            'documents' => [
                [
                    'key' => 'rencana-kerja',
                    'tab_label' => 'Rencana Kerja',
                    'title' => 'Rencana Kerja Zona Integritas 2026',
                    'description' => 'Rencana aksi pembangunan Zona Integritas RSUD R.A.A. Tjokronegoro tahun 2026.',
                    'document_url' => 'https://drive.google.com/file/d/1QadYg1DLaMPUXTuJzBSS4lmDoLCEuVmW/view',
                    'image' => '',
                    'action_label' => '',
                    'action_url' => '',
                ],
                [
                    'key' => 'jadwal-kerja',
                    'tab_label' => 'Jadwal Kerja',
                    'title' => 'Jadwal Kerja Zona Integritas 2026',
                    'description' => 'Jadwal pelaksanaan kegiatan pembangunan Zona Integritas tahun 2026.',
                    'document_url' => 'https://drive.google.com/file/d/1urYWy_PIuSW8_6LJDza2SvJyP_Epc-x9/view',
                    'image' => '',
                    'action_label' => '',
                    'action_url' => '',
                ],
                [
                    'key' => 'saluran-wbs',
                    'tab_label' => 'Saluran WBS',
                    'title' => 'Saluran Whistleblowing System (WBS)',
                    'description' => 'Panduan saluran pelaporan dugaan pelanggaran (Whistleblowing System).',
                    'document_url' => 'https://drive.google.com/file/d/1ZVUcJcA3Ngw1txrdyUN4BfloynvEFov9/view',
                    'image' => '',
                    'action_label' => 'Laporkan via WBS',
                    'action_url' => '/aduan/whistle-blowing-system-wbs',
                ],
                [
                    'key' => 'penanganan-keluhan',
                    'tab_label' => 'Penanganan Keluhan',
                    'title' => 'Prosedur Penanganan Keluhan / Komplain Pelanggan',
                    'description' => 'Alur dan prosedur penanganan keluhan atau komplain pelanggan rumah sakit.',
                    'document_url' => 'https://drive.google.com/file/d/1Cyt5wCVhXVXZzvRvZg2s0shRH_38pSyn/view',
                    'image' => '',
                    'action_label' => 'Sampaikan Pengaduan',
                    'action_url' => '/aduan/pengaduan-online-pasien',
                ],
                [
                    'key' => 'komitmen-integritas',
                    'tab_label' => 'Komitmen Integritas',
                    'title' => 'Komitmen Integritas (Pencegahan Benturan Kepentingan)',
                    'description' => 'Pernyataan komitmen integritas dan pencegahan benturan kepentingan RSUD R.A.A. Tjokronegoro.',
                    'document_url' => 'https://drive.google.com/file/d/1sv0h66ujsfnffXRiL6HMFLkJyDUwhjyo/view',
                    'image' => 'https://rsutjokronegoro.purworejokab.go.id/asset/images/WhatsApp_Image_2026-06-03_at_12_08_45_PM.jpg',
                    'action_label' => 'Lapor Benturan Kepentingan',
                    'action_url' => '/aduan/lapor-benturan-kepentingan',
                ],
            ],
        ];
    }

    public static function get(): array
    {
        $defaults = self::defaults();
        $raw = null;
        try {
            $raw = Setting::get(self::SETTING_KEY);
        } catch (\Throwable $e) {
            // Tabel settings belum siap
        }

        $data = $defaults;
        if ($raw) {
            $decoded = json_decode((string) $raw, true);
            if (is_array($decoded)) {
                $data = array_merge($defaults, $decoded);
            }
        }

        $data['documents'] = array_values(array_map(
            fn ($doc) => self::decorate($doc),
            array_filter((array) ($data['documents'] ?? []), 'is_array')
        ));

        return $data;
    }

    public static function save(array $input, ?Request $request = null): array
    {
        $current = self::get();
        $currentByKey = [];
        foreach ($current['documents'] as $doc) {
            $currentByKey[$doc['key']] = $doc;
        }

        $documents = [];
        $usedKeys = [];

        foreach ((array) ($input['documents'] ?? []) as $idx => $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $key = Str::slug(trim((string) ($row['key'] ?? '')) ?: $title) ?: ('dokumen-'.($idx + 1));
            $baseKey = $key;
            $n = 2;
            while (in_array($key, $usedKeys, true)) {
                $key = $baseKey.'-'.$n++;
            }
            $usedKeys[] = $key;

            $oldKey = trim((string) ($row['key'] ?? ''));
            $existing = $currentByKey[$oldKey] ?? [];

            $documentUrl = trim((string) ($row['document_url'] ?? ''));
            $image = trim((string) ($row['image'] ?? ($existing['image'] ?? '')));

            if ($request) {
                $pdf = $request->file("zi_files.$idx.document_file");
                if ($pdf instanceof UploadedFile && $pdf->isValid()
                    && $pdf->getMimeType() === 'application/pdf'
                    && $pdf->extension() === 'pdf') {
                    $documentUrl = '/storage/'.$pdf->storeAs(
                        'uploads/zona-integritas/docs',
                        Str::slug($title).'-'.time().'.pdf',
                        'public'
                    );
                }

                $img = $request->file("zi_files.$idx.image_file");
                $imgExt = $img instanceof UploadedFile && $img->isValid() ? strtolower((string) $img->extension()) : '';
                if ($img instanceof UploadedFile && $img->isValid()
                    && in_array($imgExt, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $image = $img->storeAs(
                        'uploads/zona-integritas',
                        Str::slug($title).'-'.time().'.'.$imgExt,
                        'public'
                    );
                }
            }

            if (! empty($row['remove_image'])) {
                $image = '';
            }

            $documents[] = [
                'key' => $key,
                'tab_label' => trim((string) ($row['tab_label'] ?? '')) ?: Str::limit($title, 24, ''),
                'title' => $title,
                'description' => trim((string) ($row['description'] ?? '')),
                'document_url' => $documentUrl,
                'image' => $image,
                'action_label' => trim((string) ($row['action_label'] ?? '')),
                'action_url' => trim((string) ($row['action_url'] ?? '')),
            ];
        }

        $payload = [
            'intro_title' => trim((string) ($input['intro_title'] ?? $current['intro_title'])),
            'intro_desc' => trim((string) ($input['intro_desc'] ?? $current['intro_desc'])),
            'documents' => $documents,
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return $payload;
    }

    /**
     * Lengkapi data dokumen dengan URL pratinjau, unduh, dan gambar siap pakai.
     */
    protected static function decorate(array $doc): array
    {
        $url = trim((string) ($doc['document_url'] ?? ''));
        $preview = null;
        $download = null;
        $open = null;

        if ($url !== '') {
            $driveId = self::extractDriveFileId($url);
            if ($driveId) {
                $preview = "https://drive.google.com/file/d/{$driveId}/preview";
                $download = "https://drive.google.com/uc?export=download&id={$driveId}";
                $open = "https://drive.google.com/file/d/{$driveId}/view";
            } else {
                $absolute = preg_match('#^https?://#i', $url) ? $url : url('/'.ltrim($url, '/'));
                $preview = $absolute;
                $download = $absolute;
                $open = $absolute;
            }
        }

        $image = trim((string) ($doc['image'] ?? ''));
        $imageUrl = null;
        if ($image !== '') {
            if (preg_match('#^https?://#i', $image)) {
                $imageUrl = $image;
            } else {
                $clean = ltrim($image, '/');
                if (str_starts_with($clean, 'storage/')) {
                    $clean = substr($clean, 8);
                }
                $imageUrl = Storage::disk('public')->exists($clean) ? asset('storage/'.$clean) : null;
            }
        }

        $actionUrl = trim((string) ($doc['action_url'] ?? ''));
        if ($actionUrl !== '' && ! preg_match('#^https?://#i', $actionUrl)) {
            $actionUrl = url('/'.ltrim($actionUrl, '/'));
        }

        return [
            'key' => (string) ($doc['key'] ?? Str::slug((string) ($doc['title'] ?? 'dokumen'))),
            'tab_label' => (string) ($doc['tab_label'] ?? ''),
            'title' => (string) ($doc['title'] ?? ''),
            'description' => (string) ($doc['description'] ?? ''),
            'document_url' => $url,
            'image' => $image,
            'action_label' => (string) ($doc['action_label'] ?? ''),
            'action_url_raw' => (string) ($doc['action_url'] ?? ''),
            'preview_url' => $preview,
            'download_url' => $download,
            'open_url' => $open,
            'image_url' => $imageUrl,
            'action_url' => $actionUrl ?: null,
        ];
    }

    public static function extractDriveFileId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        if (preg_match('/(?:drive|docs)\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)([a-zA-Z0-9_-]+)/i', $url, $m)) {
            return $m[1];
        }

        return null;
    }
}
