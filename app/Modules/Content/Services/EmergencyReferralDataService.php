<?php

namespace App\Modules\Content\Services;

use App\Models\Setting;

class EmergencyReferralDataService
{
    public const SETTING_KEY = 'emergency_referral_structured_json';

    public static function defaults(): array
    {
        return [
            // Bagian 1 Kiri: Kondisi Kritis
            'critical_badge' => 'Kondisi Kritis • Siaga 24 Jam',
            'critical_title' => 'Kapan Harus Segera Menghubungi IGD?',
            'critical_subtitle' => 'Segera hubungi Instalasi Gawat Darurat atau datang langsung apabila mengalami tanda kegawatan berikut:',
            'critical_items' => [
                [
                    'title' => 'Nyeri Dada Hebat',
                    'description' => 'Nyeri menekan, menjalar ke lengan/rahang, atau keringat dingin.',
                ],
                [
                    'title' => 'Kesulitan Bernapas',
                    'description' => 'Sesak napas mendadak, tersedak, atau bibir membiru.',
                ],
                [
                    'title' => 'Gejala Stroke',
                    'description' => 'Wajah mencong, bicara pelo, atau lemah separuh tubuh.',
                ],
                [
                    'title' => 'Trauma & Kecelakaan',
                    'description' => 'Perdarahan hebat, cedera kepala, patah tulang, atau pingsan.',
                ],
            ],
            'cta_button_text' => 'Lihat Prosedur Rujukan',

            // Bagian 1 Kanan: Layanan Ambulans Siaga
            'ambulance_badge' => 'Evakuasi & Rujukan Cepat',
            'ambulance_title' => 'Layanan Ambulans Siaga',
            'ambulance_desc' => 'Armada ambulans medis RSUD R.A.A. Tjokronegoro siap melayani penjemputan darurat maupun rujukan antar fasilitas kesehatan.',
            'ambulance_features' => [
                'Tim paramedis terlatih bersertifikasi kegawatdaruratan (ALS/BTCLS)',
                'Dilengkapi monitor jantung, oksigen medis, dan perlengkapan resusitasi',
                'Terintegrasi sistem rujukan SPGDT & SISRUTE antar rumah sakit',
            ],
            'ambulance_hours_label' => 'Siaga Setiap Hari',
            'ambulance_hours_value' => '24 Jam Non-Stop',
            'ambulance_button_text' => 'Profil IGD',

            // Bagian 2: Prosedur Rujukan Gawat Darurat
            'procedure_badge' => 'Alur Penanganan',
            'procedure_title' => 'Prosedur Rujukan Gawat Darurat',
            'procedure_subtitle' => '3 langkah cepat agar pasien segera tertangani',
            'procedure_steps' => [
                [
                    'title' => 'Stabilisasi Awal',
                    'description' => 'Pastikan kondisi sekitar aman dan lakukan pertolongan pertama seperlunya di lokasi kejadian sambil menjaga jalan napas pasien.',
                ],
                [
                    'title' => 'Hubungi Call Center IGD',
                    'description' => 'Telepon (0275) 2973040 dan sampaikan kondisi pasien, lokasi penjemputan, atau informasi rujukan dari faskes asal.',
                ],
                [
                    'title' => 'Persiapan Dokumen',
                    'description' => 'Siapkan KTP/KK, kartu BPJS Kesehatan atau asuransi lain, serta surat rujukan / hasil pemeriksaan sebelumnya jika tersedia.',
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
        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    public static function save(array $input): array
    {
        $current = self::get();

        $criticalItems = [];
        foreach (($input['critical_items'] ?? []) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $t = trim((string) ($item['title'] ?? ''));
            $d = trim((string) ($item['description'] ?? ''));
            if ($t === '' && $d === '') {
                continue;
            }
            $criticalItems[] = [
                'title' => $t,
                'description' => $d,
            ];
        }

        $ambulanceFeatures = [];
        foreach (($input['ambulance_features'] ?? []) as $feature) {
            $v = trim((string) $feature);
            if ($v !== '') {
                $ambulanceFeatures[] = $v;
            }
        }

        $procedureSteps = [];
        foreach (($input['procedure_steps'] ?? []) as $step) {
            if (!is_array($step)) {
                continue;
            }
            $t = trim((string) ($step['title'] ?? ''));
            $d = trim((string) ($step['description'] ?? ''));
            if ($t === '' && $d === '') {
                continue;
            }
            $procedureSteps[] = [
                'title' => $t,
                'description' => $d,
            ];
        }

        $payload = [
            'critical_badge' => trim((string) ($input['critical_badge'] ?? $current['critical_badge'])),
            'critical_title' => trim((string) ($input['critical_title'] ?? $current['critical_title'])),
            'critical_subtitle' => trim((string) ($input['critical_subtitle'] ?? $current['critical_subtitle'])),
            'critical_items' => $criticalItems,
            'cta_button_text' => trim((string) ($input['cta_button_text'] ?? $current['cta_button_text'])),

            'ambulance_badge' => trim((string) ($input['ambulance_badge'] ?? $current['ambulance_badge'])),
            'ambulance_title' => trim((string) ($input['ambulance_title'] ?? $current['ambulance_title'])),
            'ambulance_desc' => trim((string) ($input['ambulance_desc'] ?? $current['ambulance_desc'])),
            'ambulance_features' => $ambulanceFeatures,
            'ambulance_hours_label' => trim((string) ($input['ambulance_hours_label'] ?? $current['ambulance_hours_label'])),
            'ambulance_hours_value' => trim((string) ($input['ambulance_hours_value'] ?? $current['ambulance_hours_value'])),
            'ambulance_button_text' => trim((string) ($input['ambulance_button_text'] ?? $current['ambulance_button_text'])),

            'procedure_badge' => trim((string) ($input['procedure_badge'] ?? $current['procedure_badge'])),
            'procedure_title' => trim((string) ($input['procedure_title'] ?? $current['procedure_title'])),
            'procedure_subtitle' => trim((string) ($input['procedure_subtitle'] ?? $current['procedure_subtitle'])),
            'procedure_steps' => $procedureSteps,
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $payload;
    }
}
