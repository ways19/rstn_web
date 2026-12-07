<?php

namespace App\Modules\Content\Services;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QualityIndicatorDataService
{
    public const SETTING_KEY = 'quality_indicators_structured_json';

    public const DEFAULT_MONTH_LABELS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public static function defaults(): array
    {
        return [
            'intro_badge' => '',
            'intro_title' => 'Indikator Nasional Mutu (INM) RSUD R.A.A. Tjokronegoro',
            'intro_desc' => 'Publikasi berkala capaian Indikator Nasional Mutu (INM) sebagai wujud komitmen keterbukaan informasi, peningkatan mutu pelayanan, dan keselamatan pasien.',
            'items' => [
                [
                    'slug' => 'kepatuhan-kebersihan-tangan-2025',
                    'title' => 'Kepatuhan Kebersihan Tangan',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '≥ 85%',
                    'target_value' => 85,
                    'target_type' => 'min',
                    'achievement' => '94,05% (Des)',
                    'status' => 'tercapai',
                    'summary' => 'RSUD R.A.A. Tjokronegoro menunjukkan performa yang sangat baik dan terus meningkat pada indikator Kepatuhan Kebersihan Tangan. Sepanjang tahun 2025, seluruh capaian bulanan selalu melampaui target minimal ≥ 85%, meningkat konsisten dari 89,94% pada Januari hingga mencapai 94,05% pada Desember 2025.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [89.94, 90.42, 90.85, 91.20, 91.68, 92.15, 92.40, 92.88, 93.12, 93.45, 93.78, 94.05],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'kepatuhan-penggunaan-apd-2025',
                    'title' => 'Kepatuhan Penggunaan Alat Pelindung Diri (APD)',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '100%',
                    'target_value' => 100,
                    'target_type' => 'min',
                    'achievement' => '100%',
                    'status' => 'tercapai',
                    'summary' => 'Kepatuhan penggunaan Alat Pelindung Diri (APD) di RSUD R.A.A. Tjokronegoro menunjukkan komitmen yang kuat dalam perlindungan staf dan pasien. Petugas secara konsisten mematuhi penggunaan APD sesuai indikasi dan standar PPI pada setiap tindakan pelayanan.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [98.50, 98.80, 99.10, 99.25, 99.40, 99.50, 99.65, 99.80, 99.90, 100, 100, 100],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'kepatuhan-identifikasi-pasien-2025',
                    'title' => 'Kepatuhan Identifikasi Pasien',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '100%',
                    'target_value' => 100,
                    'target_type' => 'min',
                    'achievement' => '99,9% – 100%',
                    'status' => 'tercapai',
                    'summary' => 'Indikator Kepatuhan Identifikasi Pasien menunjukkan komitmen keselamatan pasien yang sangat stabil dan hampir sempurna sepanjang tahun 2025. Dengan target mutlak 100%, realisasi di lapangan secara konsisten berada di angka 100% dengan fluktuasi sangat tipis pada Maret (99,91%) dan November (99,93%).',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [100, 100, 99.91, 100, 100, 100, 100, 100, 100, 100, 99.93, 100],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'waktu-tanggap-operasi-seksio-caesarea-emergensi-2025',
                    'title' => 'Waktu Tanggap Operasi Seksio Caesarea Emergensi',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '≥ 80% (≤ 30 menit)',
                    'target_value' => 80,
                    'target_type' => 'min',
                    'achievement' => '95,4%',
                    'status' => 'tercapai',
                    'summary' => 'Mengukur kecepatan waktu tanggap (response time) pelaksanaan operasi seksio sesarea emergensi sejak keputusan tindakan operasi ditetapkan hingga tindakan dimulai (standar ≤ 30 menit). Sepanjang 2025 capaian konsisten berada jauh di atas target ≥ 80%.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [92.0, 93.5, 94.0, 95.0, 94.2, 95.5, 96.0, 95.0, 95.8, 96.2, 95.0, 95.4],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'waktu-tunggu-rawat-jalan-2025',
                    'title' => 'Waktu Tunggu Rawat Jalan',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '≥ 80% (≤ 60 menit)',
                    'target_value' => 80,
                    'target_type' => 'min',
                    'achievement' => '92,25% (Des)',
                    'status' => 'tercapai',
                    'summary' => 'Waktu tunggu rawat jalan menunjukkan performa yang sangat baik di kuartal pertama, namun mengalami tantangan di pertengahan tahun. Capaian sempat berada di bawah target ≥ 80% pada Mei (78,13%) serta periode Juli–November dengan titik terendah 64,06%. Namun, rumah sakit berhasil melakukan pemulihan signifikan di bulan Desember dengan lonjakan capaian hingga 92,25%, menandakan efektivitas perbaikan sistem layanan di akhir tahun.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [93.43, 93.54, 90.48, 90.50, 78.13, 84.38, 64.06, 70.31, 67.97, 65.83, 64.06, 92.25],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'penundaan-operasi-elektif-2025',
                    'title' => 'Penundaan Operasi Elektif',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '< 5%',
                    'target_value' => 5,
                    'target_type' => 'max',
                    'achievement' => '0%',
                    'status' => 'tercapai',
                    'summary' => 'Indikator penundaan operasi elektif menunjukkan kinerja yang sangat stabil dan konsisten sepanjang tahun. Dengan target maksimal di bawah 5%, RSUD R.A.A. Tjokronegoro berhasil mempertahankan angka penundaan operasi elektif di angka 0% secara terus-menerus dari Januari hingga Desember 2025.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'kepatuhan-waktu-visite-dokter-2025',
                    'title' => 'Kepatuhan Waktu Visite Dokter',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '≥ 80%',
                    'target_value' => 80,
                    'target_type' => 'min',
                    'achievement' => '88,4%',
                    'status' => 'tercapai',
                    'summary' => 'Kepatuhan Dokter Penanggung Jawab Pelayanan (DPJP) dalam melaksanakan visite pasien rawat inap pada rentang waktu yang ditetapkan (06.00 – 14.00 WIB) secara umum berada di atas target ≥ 80% sepanjang tahun 2025.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [85.2, 86.0, 86.5, 87.1, 86.8, 87.5, 88.0, 87.9, 88.2, 88.6, 88.1, 88.4],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'waktu-lapor-hasil-nilai-kritis-laboratorium-2025',
                    'title' => 'Waktu Lapor Hasil Nilai Kritis Laboratorium',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '100% (< 30 menit)',
                    'target_value' => 100,
                    'target_type' => 'min',
                    'achievement' => '100%',
                    'status' => 'tercapai',
                    'summary' => 'RSUD R.A.A. Tjokronegoro mencatatkan kinerja konsisten dan sempurna sepanjang tahun 2025. Seluruh capaian bulanan dari Januari hingga Desember berhasil mencapai 100% pelaporan hasil nilai kritis laboratorium kurang dari 30 menit, tepat sesuai target keselamatan pasien.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'kepatuhan-penggunaan-formularium-nasional-2025',
                    'title' => 'Kepatuhan Penggunaan Formularium Nasional (FORNAS)',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '≥ 80%',
                    'target_value' => 80,
                    'target_type' => 'min',
                    'achievement' => '91,2%',
                    'status' => 'tercapai',
                    'summary' => 'Dalam tata kelola pelayanan kefarmasian sepanjang tahun 2025, tingkat kesesuaian peresepan obat terhadap daftar Formularium Nasional (FORNAS) di RSUD R.A.A. Tjokronegoro konsisten melampaui target standar minimal ≥ 80%.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [88.5, 89.0, 89.4, 90.1, 89.8, 90.5, 90.2, 90.7, 91.0, 90.8, 91.1, 91.2],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'kepatuhan-terhadap-clinical-pathway-2025',
                    'title' => 'Kepatuhan Terhadap Alur Klinis (Clinical Pathway)',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '≥ 80%',
                    'target_value' => 80,
                    'target_type' => 'min',
                    'achievement' => '70,0% (Des)',
                    'status' => 'evaluasi',
                    'summary' => 'Kepatuhan terhadap Clinical Pathway menunjukkan performa yang fluktuatif sepanjang tahun 2025. Pada awal tahun (Januari–Februari), capaian tercatat sempurna di angka 100%, namun pada bulan-bulan berikutnya mayoritas berada di bawah target minimal ≥ 80% dengan titik terendah pada Oktober (55,56%) sebelum berangsur pulih menjadi 70% pada Desember 2025.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [100, 100, 74.5, 68.2, 76.0, 72.4, 71.0, 66.5, 62.0, 55.56, 64.0, 70.0],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'kepatuhan-upaya-pencegahan-risiko-pasien-jatuh-2025',
                    'title' => 'Kepatuhan Upaya Pencegahan Risiko Pasien Jatuh',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '100%',
                    'target_value' => 100,
                    'target_type' => 'min',
                    'achievement' => '100%',
                    'status' => 'tercapai',
                    'summary' => 'RSUD R.A.A. Tjokronegoro berhasil mempertahankan performa sempurna pada indikator keselamatan upaya pencegahan risiko pasien jatuh sepanjang tahun 2025. Seluruh capaian bulanan dari Januari hingga Desember konsisten tercatat di angka 100%.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'kecepatan-waktu-tanggap-terhadap-komplain-2025',
                    'title' => 'Kecepatan Waktu Tanggap Terhadap Komplain',
                    'year' => '2025',
                    'period' => 'Januari – Desember 2025',
                    'target' => '≥ 80%',
                    'target_value' => 80,
                    'target_type' => 'min',
                    'achievement' => '96,5%',
                    'status' => 'tercapai',
                    'summary' => 'Mengukur kecepatan tim Humas & Pengaduan RSUD dalam menanggapi dan menindaklanjuti keluhan pasien maupun keluarga sesuai tingkat prioritas (grading merah, kuning, hijau). Capaian sepanjang 2025 konsisten tinggi di atas target ≥ 80%.',
                    'chart_labels' => self::DEFAULT_MONTH_LABELS,
                    'monthly_data' => [95.0, 96.0, 94.5, 95.8, 96.2, 95.0, 97.0, 96.4, 95.5, 96.8, 96.0, 96.5],
                    'image' => '',
                    'document_url' => '',
                ],
                [
                    'slug' => 'kepuasan-pasien-dan-keluarga-2025',
                    'title' => 'Kepuasan Pasien dan Keluarga',
                    'year' => '2025',
                    'period' => 'Semester I & II 2025',
                    'target' => '≥ 76,61%',
                    'target_value' => 76.61,
                    'target_type' => 'min',
                    'achievement' => '86,4% (Sem II)',
                    'status' => 'tercapai',
                    'summary' => 'Indikator Kepuasan Pasien dan Keluarga menunjukkan tren positif dan peningkatan yang konsisten sepanjang tahun 2025 berdasarkan evaluasi survei kepuasan masyarakat per semester, melampaui standar minimal Kemenkes ≥ 76,61%.',
                    'chart_labels' => ['Semester I', 'Semester II'],
                    'monthly_data' => [83.2, 86.4],
                    'image' => '',
                    'document_url' => '',
                ],
            ],
        ];
    }

    public static function get(): array
    {
        $defaults = self::defaults();
        $raw = Setting::get(self::SETTING_KEY);
        if (!$raw) {
            return $defaults;
        }

        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        $merged = array_merge($defaults, $decoded);
        $merged['items'] = array_values(array_map(function ($item, $idx) {
            return self::normalizeItem($item, $idx);
        }, $merged['items'] ?? [], array_keys($merged['items'] ?? [])));

        return $merged;
    }

    public static function findBySlug(string $slug): ?array
    {
        $data = self::get();
        foreach ($data['items'] as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function normalizeItem(array $item, int $idx = 0): array
    {
        $title = trim((string) ($item['title'] ?? 'Indikator Mutu'));
        $year = trim((string) ($item['year'] ?? date('Y')));
        $slug = trim((string) ($item['slug'] ?? ''));
        if ($slug === '') {
            $slug = Str::slug($title . '-' . $year) ?: ('indikator-mutu-' . ($idx + 1));
        }

        $monthlyData = [];
        if (isset($item['monthly_data']) && is_array($item['monthly_data'])) {
            foreach ($item['monthly_data'] as $val) {
                if ($val !== '' && $val !== null && is_numeric($val)) {
                    $monthlyData[] = round((float) $val, 2);
                }
            }
        }

        $chartLabels = isset($item['chart_labels']) && is_array($item['chart_labels']) && count($item['chart_labels']) === count($monthlyData)
            ? array_values($item['chart_labels'])
            : (count($monthlyData) === 2
                ? ['Semester I', 'Semester II']
                : (count($monthlyData) === 4
                    ? ['TW I', 'TW II', 'TW III', 'TW IV']
                    : array_slice(self::DEFAULT_MONTH_LABELS, 0, count($monthlyData))));

        $targetVal = isset($item['target_value']) && is_numeric($item['target_value'])
            ? (float) $item['target_value']
            : self::extractNumericTarget((string) ($item['target'] ?? ''));

        $targetType = ($item['target_type'] ?? '') === 'max'
            || str_contains((string) ($item['target'] ?? ''), '<')
            ? 'max'
            : 'min';

        return [
            'slug' => $slug,
            'title' => $title,
            'year' => $year,
            'period' => trim((string) ($item['period'] ?? '')),
            'target' => trim((string) ($item['target'] ?? '')),
            'target_value' => $targetVal,
            'target_type' => $targetType,
            'achievement' => trim((string) ($item['achievement'] ?? '')),
            'status' => ($item['status'] ?? 'tercapai') === 'evaluasi' ? 'evaluasi' : 'tercapai',
            'summary' => trim((string) ($item['summary'] ?? '')),
            'chart_labels' => $chartLabels,
            'monthly_data' => $monthlyData,
            'image' => trim((string) ($item['image'] ?? '')),
            'document_url' => trim((string) ($item['document_url'] ?? '')),
        ];
    }

    protected static function extractNumericTarget(string $target): ?float
    {
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*%/', $target, $m)) {
            return (float) str_replace(',', '.', $m[1]);
        }
        return null;
    }

    public static function save(array $input, ?Request $request = null): array
    {
        $current = self::get();
        $items = [];
        $usedSlugs = [];

        foreach (($input['items'] ?? []) as $idx => $row) {
            if (!is_array($row)) {
                continue;
            }
            $title = trim((string) ($row['title'] ?? ''));
            $summary = trim((string) ($row['summary'] ?? ''));
            if ($title === '' && $summary === '') {
                continue;
            }

            $imageUrl = trim((string) ($row['image'] ?? ''));
            if ($request && $request->hasFile("qi_images.{$idx}")) {
                $file = $request->file("qi_images.{$idx}");
                if ($file && $file->isValid()) {
                    $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                    $filename = Str::slug($title ?: 'indikator-mutu') . '-' . time() . '-' . $idx . '.' . $ext;
                    $path = $file->storeAs('uploads/indikator-mutu', $filename, 'public');
                    $imageUrl = Storage::url($path);
                }
            }

            $docUrl = trim((string) ($row['document_url'] ?? ''));
            if ($request && $request->hasFile("qi_documents.{$idx}")) {
                $docFile = $request->file("qi_documents.{$idx}");
                if ($docFile && $docFile->isValid()) {
                    $ext = strtolower($docFile->getClientOriginalExtension() ?: 'pdf');
                    $filename = Str::slug($title ?: 'laporan-mutu') . '-' . time() . '-' . $idx . '.' . $ext;
                    $path = $docFile->storeAs('uploads/indikator-mutu/docs', $filename, 'public');
                    $docUrl = Storage::url($path);
                }
            }

            $year = trim((string) ($row['year'] ?? date('Y'))) ?: date('Y');
            $baseSlug = Str::slug(trim((string) ($row['slug'] ?? '')) ?: ($title . '-' . $year)) ?: ('indikator-mutu-' . ($idx + 1));
            $slug = $baseSlug;
            $c = 2;
            while (in_array($slug, $usedSlugs, true)) {
                $slug = $baseSlug . '-' . $c;
                $c++;
            }
            $usedSlugs[] = $slug;

            // Parse monthly_data_str (e.g. "93.43, 93.54, 90.48...") or monthly_data array
            $monthlyData = [];
            if (isset($row['monthly_data_str']) && trim((string) $row['monthly_data_str']) !== '') {
                $parts = preg_split('/[\s,;]+/', trim((string) $row['monthly_data_str']));
                foreach ($parts as $p) {
                    $num = str_replace('%', '', trim($p));
                    if ($num !== '' && is_numeric($num)) {
                        $monthlyData[] = round((float) $num, 2);
                    }
                }
            } elseif (isset($row['monthly_data']) && is_array($row['monthly_data'])) {
                foreach ($row['monthly_data'] as $v) {
                    if ($v !== '' && is_numeric($v)) {
                        $monthlyData[] = round((float) $v, 2);
                    }
                }
            }

            $targetStr = trim((string) ($row['target'] ?? ''));
            $targetValue = isset($row['target_value']) && $row['target_value'] !== '' && is_numeric($row['target_value'])
                ? (float) $row['target_value']
                : self::extractNumericTarget($targetStr);

            $targetType = ($row['target_type'] ?? '') === 'max' || str_contains($targetStr, '<') ? 'max' : 'min';

            $items[] = self::normalizeItem([
                'slug' => $slug,
                'title' => $title,
                'year' => $year,
                'period' => trim((string) ($row['period'] ?? '')),
                'target' => $targetStr,
                'target_value' => $targetValue,
                'target_type' => $targetType,
                'achievement' => trim((string) ($row['achievement'] ?? '')),
                'status' => ($row['status'] ?? 'tercapai') === 'evaluasi' ? 'evaluasi' : 'tercapai',
                'summary' => $summary,
                'monthly_data' => $monthlyData,
                'image' => $imageUrl,
                'document_url' => $docUrl,
            ], $idx);
        }

        $payload = [
            'intro_badge' => trim((string) ($input['intro_badge'] ?? $current['intro_badge'])),
            'intro_title' => trim((string) ($input['intro_title'] ?? $current['intro_title'])),
            'intro_desc' => trim((string) ($input['intro_desc'] ?? $current['intro_desc'])),
            'items' => $items,
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $payload;
    }
}
