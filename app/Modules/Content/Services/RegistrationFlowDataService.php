<?php

namespace App\Modules\Content\Services;

use App\Models\Setting;

class RegistrationFlowDataService
{
    public const SETTING_KEY = 'page_alur_pendaftaran_content';

    public static function defaults(): array
    {
        return [
            'header_title' => 'Alur Pendaftaran',
            'header_desc' => 'Panduan persyaratan dokumen serta tahapan pendaftaran pasien secara online maupun langsung di RSUD R.A.A. Tjokronegoro.',

            'requirement_cards' => [
                [
                    'title' => 'Pasien Umum',
                    'desc' => 'Dapat mendaftar secara langsung di loket maupun online melalui SAPA RSTN.',
                    'badge' => '',
                    'highlight' => false,
                    'items' => [
                        'Kartu Tanda Penduduk (KTP) atau Kartu Identitas Anak (KIA)',
                        'Kartu Identitas Berobat (KIB) bagi pasien lama jika tersedia',
                        'Bukti antrean online SAPA RSTN apabila mendaftar secara daring',
                    ],
                ],
                [
                    'title' => 'Pasien BPJS Kesehatan',
                    'desc' => 'Gunakan aplikasi Mobile JKN untuk pendaftaran dan pengambilan antrean online.',
                    'badge' => 'Mobile JKN',
                    'highlight' => true,
                    'items' => [
                        'Kartu JKN-KIS / KTP yang terintegrasi kepesertaan BPJS aktif',
                        'Surat rujukan dari FKTP (Puskesmas/Klinik) yang masih berlaku',
                        'Surat kontrol bagi pasien kunjungan ulang sesuai jadwal dokter',
                        'Antrean online aktif melalui aplikasi Mobile JKN',
                    ],
                ],
                [
                    'title' => 'Asuransi & Kerja Sama',
                    'desc' => 'Dokumen tambahan menyesuaikan jenis layanan dan penjamin pasien.',
                    'badge' => '',
                    'highlight' => false,
                    'items' => [
                        'Kartu asuransi swasta aktif (jika menggunakan penjamin asuransi)',
                        'Surat jaminan / pengantar perusahaan bagi pasien kerja sama',
                        'Hasil pemeriksaan penunjang sebelumnya bila diperlukan dokter',
                    ],
                ],
            ],

            'arrival_title' => 'Visual Alur Kedatangan Pasien',
            'arrival_subtitle' => '5 tahapan singkat saat berkunjung ke RSUD R.A.A. Tjokronegoro',
            'arrival_steps' => [
                ['no' => '01', 'title' => 'Pendaftaran', 'desc' => 'Daftar online via SAPA RSTN / Mobile JKN atau langsung di loket RS.'],
                ['no' => '02', 'title' => 'Ambil Antrean', 'desc' => 'Check-in antrean online di anjungan atau ambil nomor antrean loket.'],
                ['no' => '03', 'title' => 'Verifikasi', 'desc' => 'Petugas memverifikasi identitas, kartu penjamin, dan surat rujukan.'],
                ['no' => '04', 'title' => 'Poliklinik', 'desc' => 'Menuju ruang tunggu poliklinik tujuan sesuai panggilan nomor antrean.'],
                ['no' => '05', 'title' => 'Pelayanan', 'desc' => 'Pemeriksaan dokter spesialis, pengambilan obat farmasi, atau tindakan lanjut.'],
            ],

            'online_eyebrow' => 'Layanan Digital',
            'online_title' => 'Pendaftaran Online',
            'online_badge' => 'Lebih Cepat',
            'online_steps' => [
                ['title' => 'Pasien Umum — SAPA RSTN', 'desc' => 'Buka portal SAPA RSTN, pilih poliklinik & dokter spesialis, lalu lengkapi data pasien.'],
                ['title' => 'Pasien BPJS — Mobile JKN', 'desc' => 'Buka menu Pendaftaran Pelayanan di aplikasi Mobile JKN dan ikuti petunjuk hingga mendapat kode booking.'],
                ['title' => 'Simpan Bukti & Check-in', 'desc' => 'Simpan nomor antrean/QR booking, lalu lakukan check-in saat tiba di rumah sakit sesuai jadwal.'],
            ],
            'online_cta_label' => 'Mulai Pendaftaran Online (SAPA RSTN)',
            'online_cta_url' => 'https://sapa.rstjokronegoro.id/jadwal-dokter',

            'offline_eyebrow' => 'Layanan di Rumah Sakit',
            'offline_title' => 'Pendaftaran Langsung',
            'offline_badge' => 'Loket RS',
            'offline_steps' => [
                ['title' => 'Datang ke Loket Pendaftaran', 'desc' => 'Kunjungi gedung pendaftaran RSUD R.A.A. Tjokronegoro dan ambil nomor antrean sesuai jenis pasien.'],
                ['title' => 'Serahkan Dokumen Persyaratan', 'desc' => 'Tunjukkan KTP/KIA, kartu BPJS/asuransi, serta surat rujukan atau surat kontrol kepada petugas loket.'],
                ['title' => 'Verifikasi & Menuju Poliklinik', 'desc' => 'Setelah pendaftaran terverifikasi, ikuti arahan petugas menuju ruang tunggu poliklinik yang dituju.'],
            ],
            'offline_note' => 'Periksa kembali kelengkapan dokumen sebelum berangkat agar antrean berjalan lebih cepat.',

            'help_title' => 'Butuh Bantuan Pendaftaran?',
            'help_desc' => 'Hubungi layanan informasi kami apabila membutuhkan bantuan atau mengalami kendala saat mendaftar.',
        ];
    }

    public static function get(): array
    {
        $defaults = self::defaults();
        $raw = Setting::get(self::SETTING_KEY);
        if (!$raw) {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        return array_merge($defaults, $decoded);
    }

    public static function save(array $input): void
    {
        $defaults = self::defaults();

        $cleanText = fn ($val, $fallback = '') => trim((string) ($val ?? $fallback));

        // 1. Kartu persyaratan dokumen
        $rawCards = is_array($input['requirement_cards'] ?? null) ? $input['requirement_cards'] : $defaults['requirement_cards'];
        $cards = [];
        foreach (array_values($rawCards) as $idx => $card) {
            if (!is_array($card)) {
                continue;
            }
            $title = trim((string) ($card['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $rawItems = is_array($card['items'] ?? null) ? $card['items'] : [];
            $items = array_values(array_filter(array_map(fn ($x) => trim((string) $x), $rawItems), fn ($x) => $x !== ''));

            $cards[] = [
                'title' => $title,
                'desc' => trim((string) ($card['desc'] ?? '')),
                'badge' => trim((string) ($card['badge'] ?? '')),
                'highlight' => !empty($card['highlight']),
                'items' => $items,
            ];
        }

        // 2. Tahapan Visual Alur Kedatangan
        $rawArrival = is_array($input['arrival_steps'] ?? null) ? $input['arrival_steps'] : $defaults['arrival_steps'];
        $arrivalSteps = [];
        foreach (array_values($rawArrival) as $idx => $step) {
            if (!is_array($step)) {
                continue;
            }
            $title = trim((string) ($step['title'] ?? ''));
            $desc = trim((string) ($step['desc'] ?? ''));
            if ($title === '' && $desc === '') {
                continue;
            }
            $arrivalSteps[] = [
                'no' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'title' => $title,
                'desc' => $desc,
            ];
        }

        // 3. Langkah Pendaftaran Online
        $rawOnline = is_array($input['online_steps'] ?? null) ? $input['online_steps'] : $defaults['online_steps'];
        $onlineSteps = [];
        foreach (array_values($rawOnline) as $step) {
            if (!is_array($step)) {
                continue;
            }
            $title = trim((string) ($step['title'] ?? ''));
            $desc = trim((string) ($step['desc'] ?? ''));
            if ($title === '' && $desc === '') {
                continue;
            }
            $onlineSteps[] = ['title' => $title, 'desc' => $desc];
        }

        // 4. Langkah Pendaftaran Langsung
        $rawOffline = is_array($input['offline_steps'] ?? null) ? $input['offline_steps'] : $defaults['offline_steps'];
        $offlineSteps = [];
        foreach (array_values($rawOffline) as $step) {
            if (!is_array($step)) {
                continue;
            }
            $title = trim((string) ($step['title'] ?? ''));
            $desc = trim((string) ($step['desc'] ?? ''));
            if ($title === '' && $desc === '') {
                continue;
            }
            $offlineSteps[] = ['title' => $title, 'desc' => $desc];
        }

        $payload = [
            'header_title' => $cleanText($input['header_title'] ?? null, $defaults['header_title']),
            'header_desc' => $cleanText($input['header_desc'] ?? null, $defaults['header_desc']),
            'requirement_cards' => !empty($cards) ? $cards : $defaults['requirement_cards'],
            'arrival_title' => $cleanText($input['arrival_title'] ?? null, $defaults['arrival_title']),
            'arrival_subtitle' => $cleanText($input['arrival_subtitle'] ?? null, $defaults['arrival_subtitle']),
            'arrival_steps' => !empty($arrivalSteps) ? $arrivalSteps : $defaults['arrival_steps'],
            'online_eyebrow' => $cleanText($input['online_eyebrow'] ?? null, $defaults['online_eyebrow']),
            'online_title' => $cleanText($input['online_title'] ?? null, $defaults['online_title']),
            'online_badge' => $cleanText($input['online_badge'] ?? null, $defaults['online_badge']),
            'online_steps' => !empty($onlineSteps) ? $onlineSteps : $defaults['online_steps'],
            'online_cta_label' => $cleanText($input['online_cta_label'] ?? null, $defaults['online_cta_label']),
            'online_cta_url' => $cleanText($input['online_cta_url'] ?? null, $defaults['online_cta_url']),
            'offline_eyebrow' => $cleanText($input['offline_eyebrow'] ?? null, $defaults['offline_eyebrow']),
            'offline_title' => $cleanText($input['offline_title'] ?? null, $defaults['offline_title']),
            'offline_badge' => $cleanText($input['offline_badge'] ?? null, $defaults['offline_badge']),
            'offline_steps' => !empty($offlineSteps) ? $offlineSteps : $defaults['offline_steps'],
            'offline_note' => $cleanText($input['offline_note'] ?? null, $defaults['offline_note']),
            'help_title' => $cleanText($input['help_title'] ?? null, $defaults['help_title']),
            'help_desc' => $cleanText($input['help_desc'] ?? null, $defaults['help_desc']),
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'pages');
    }
}
