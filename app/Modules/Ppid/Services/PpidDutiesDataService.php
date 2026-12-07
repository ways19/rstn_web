<?php

namespace App\Modules\Ppid\Services;

use App\Models\Setting;

class PpidDutiesDataService
{
    public const SETTING_KEY = 'ppid_duties_structured_json';

    public static function defaults(): array
    {
        return [
            'main_duties' => [
                [
                    'title' => 'Pengumpulan Data & Dokumentasi',
                    'description' => 'Mengoordinasikan pengumpulan, penyimpanan, dan pengelolaan dokumen/bahan informasi publik dari seluruh instalasi dan unit kerja RSUD R.A.A. Tjokronegoro.',
                ],
                [
                    'title' => 'Verifikasi & Pemutakhiran DIP',
                    'description' => 'Melakukan verifikasi data serta memutakhirkan Daftar Informasi Publik (DIP) rumah sakit secara berkala.',
                ],
                [
                    'title' => 'Pengujian Pengecualian Informasi',
                    'description' => 'Mengidentifikasi data sensitif (termasuk rekam medis dan rahasia jabatan) untuk diuji konsekuensinya bersama PPID Utama.',
                ],
                [
                    'title' => 'Pelayanan Informasi Publik',
                    'description' => 'Menerima, mencatat, dan memproses permohonan informasi publik masyarakat secara efisien, akuntabel, dan transparan serta menyampaikan laporan rekapitulasi pelayanan informasi publik secara berkala kepada PPID Utama.',
                ],
            ],
            'operational_functions' => [
                [
                    'title' => 'Fungsi Pengelolaan',
                    'description' => 'Sebagai pusat pengumpulan, pengolahan, dan penyimpanan dokumen serta data publik internal RSUD R.A.A. Tjokronegoro.',
                ],
                [
                    'title' => 'Fungsi Pelayanan',
                    'description' => 'Melayani setiap permohonan informasi dari masyarakat sesuai dengan hak keterbukaan informasi publik.',
                ],
                [
                    'title' => 'Fungsi Klasifikasi',
                    'description' => 'Menyeleksi dan mengelompokkan informasi publik (berkala, serta-merta, setiap saat, dan yang dikecualikan).',
                ],
                [
                    'title' => 'Fungsi Koordinasi',
                    'description' => 'Menjadi penghubung komunikasi antara unit teknis internal rumah sakit dengan PPID Utama Daerah.',
                ],
            ],
            'authorities' => [
                'Meminta dan memperoleh informasi dari unit kerja di lingkungan RSUD R.A.A. Tjokronegoro yang berkaitan dengan pelayanan informasi publik.',
                'Menetapkan dan mengusulkan informasi yang dapat diberikan kepada pemohon sesuai dengan ketentuan peraturan perundang-undangan.',
                'Melakukan koordinasi dengan PPID Utama dalam pengelolaan, pelayanan, dan penyelesaian sengketa informasi publik.',
            ],
            'confidentiality_title' => 'Catatan Kerahasiaan Medis',
            'confidentiality_note' => 'Informasi yang berkaitan dengan rekam medis dan data kesehatan pasien wajib dijaga kerahasiaannya sesuai dengan ketentuan peraturan perundang-undangan dan hanya dapat diberikan kepada pihak yang berhak.',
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
        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    public static function save(array $input): array
    {
        $current = self::get();

        $mainDuties = [];
        foreach (($input['main_duties'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $t = trim((string) ($row['title'] ?? ''));
            $d = trim((string) ($row['description'] ?? ''));
            if ($t === '' && $d === '') continue;
            $mainDuties[] = ['title' => $t, 'description' => $d];
        }

        $functions = [];
        foreach (($input['operational_functions'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $t = trim((string) ($row['title'] ?? ''));
            $d = trim((string) ($row['description'] ?? ''));
            if ($t === '' && $d === '') continue;
            $functions[] = ['title' => $t, 'description' => $d];
        }

        $authorities = [];
        foreach (($input['authorities'] ?? []) as $line) {
            $v = trim((string) $line);
            if ($v !== '') {
                $authorities[] = $v;
            }
        }

        $payload = [
            'main_duties' => $mainDuties,
            'operational_functions' => $functions,
            'authorities' => $authorities,
            'confidentiality_title' => trim((string) ($input['confidentiality_title'] ?? $current['confidentiality_title'])),
            'confidentiality_note' => trim((string) ($input['confidentiality_note'] ?? $current['confidentiality_note'])),
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $payload;
    }
}
