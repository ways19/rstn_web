<?php

namespace App\Modules\Content\Services;

use App\Models\Setting;

class VisitingRulesDataService
{
    public const SETTING_KEY = 'visiting_rules_structured_json';

    public static function defaults(): array
    {
        return [
            'schedule_label' => 'Jam Besuk Rawat Inap',
            'schedule_title' => 'Jadwal Jam Berkunjung',
            'schedule_subtitle' => 'Berlaku setiap hari (Senin s/d Minggu & hari libur)',
            'sessions' => [
                ['label' => 'Sesi Pagi', 'time' => '10:00 – 12:00', 'zone' => 'WIB'],
                ['label' => 'Sesi Sore', 'time' => '16:00 – 18:00', 'zone' => 'WIB'],
            ],
            'notice_text' => 'Di luar jam berkunjung tersebut, pengunjung tidak diperkenankan memasuki area ruang perawatan demi kelancaran tindakan medis dan waktu istirahat pasien.',
            'rules_title' => 'Pedoman Selama Berkunjung',
            'rules_subtitle' => 'Mohon dipatuhi oleh seluruh keluarga & pembesuk pasien',
            'rules' => [
                [
                    'title' => 'Batas Jumlah Pengunjung',
                    'desc' => 'Maksimal 2 orang pengunjung diperbolehkan masuk ke ruang perawatan secara bergantian untuk menjaga kenyamanan dan sirkulasi udara.',
                ],
                [
                    'title' => 'Batasan Usia Anak-anak',
                    'desc' => 'Anak di bawah usia 12 tahun tidak diperkenankan memasuki area perawatan karena rentan terhadap risiko penularan infeksi.',
                ],
                [
                    'title' => 'Protokol Kebersihan Tangan',
                    'desc' => 'Wajib mencuci tangan dengan sabun atau hand sanitizer yang tersedia sebelum dan sesudah mengunjungi pasien.',
                ],
                [
                    'title' => 'Menjaga Ketenangan',
                    'desc' => 'Mohon tidak berbicara dengan suara keras serta mengatur ponsel dalam mode senyap atau getar selama berada di ruang rawat.',
                ],
                [
                    'title' => 'Privasi & Dokumentasi',
                    'desc' => 'Dilarang mengambil foto, video, atau merekam suara pasien maupun petugas medis tanpa izin resmi dari pihak rumah sakit.',
                ],
                [
                    'title' => 'Kawasan Bebas Rokok',
                    'desc' => 'Dilarang keras merokok, menggunakan rokok elektrik, atau membawa benda pemicu api di seluruh area lingkungan rumah sakit.',
                ],
            ],
            'contact_title' => 'Ada Pertanyaan Mengenai Kunjungan?',
            'contact_text' => 'Hubungi layanan informasi RSUD R.A.A. Tjokronegoro untuk bantuan terkait ruang rawat inap dan fasilitas pengunjung.',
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

        $sessions = [];
        foreach (($input['sessions'] ?? []) as $s) {
            if (!is_array($s)) continue;
            $label = trim((string) ($s['label'] ?? ''));
            $time = trim((string) ($s['time'] ?? ''));
            $zone = trim((string) ($s['zone'] ?? 'WIB'));
            if ($label === '' && $time === '') continue;
            $sessions[] = ['label' => $label, 'time' => $time, 'zone' => $zone ?: 'WIB'];
        }

        $rules = [];
        foreach (($input['rules'] ?? []) as $r) {
            if (!is_array($r)) continue;
            $title = trim((string) ($r['title'] ?? ''));
            $desc = trim((string) ($r['desc'] ?? ''));
            if ($title === '' && $desc === '') continue;
            $rules[] = ['title' => $title, 'desc' => $desc];
        }

        $payload = [
            'schedule_label' => trim((string) ($input['schedule_label'] ?? $current['schedule_label'])),
            'schedule_title' => trim((string) ($input['schedule_title'] ?? $current['schedule_title'])),
            'schedule_subtitle' => trim((string) ($input['schedule_subtitle'] ?? $current['schedule_subtitle'])),
            'sessions' => $sessions,
            'notice_text' => trim((string) ($input['notice_text'] ?? $current['notice_text'])),
            'rules_title' => trim((string) ($input['rules_title'] ?? $current['rules_title'])),
            'rules_subtitle' => trim((string) ($input['rules_subtitle'] ?? $current['rules_subtitle'])),
            'rules' => $rules,
            'contact_title' => trim((string) ($input['contact_title'] ?? $current['contact_title'])),
            'contact_text' => trim((string) ($input['contact_text'] ?? $current['contact_text'])),
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $payload;
    }
}
