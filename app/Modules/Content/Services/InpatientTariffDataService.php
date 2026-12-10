<?php

namespace App\Modules\Content\Services;

use App\Models\Setting;

class InpatientTariffDataService
{
    public const SETTING_KEY = 'inpatient_tariff_structured_json';

    /**
     * Daftar kategori kelas perawatan untuk filter tampilan publik & CMS.
     *
     * @return array<string, string>
     */
    public static function categories(): array
    {
        return [
            'reguler' => 'Kelas Reguler',
            'kebidanan' => 'Kebidanan',
            'intensif' => 'Intensif & Perinatologi',
            'vip' => 'VIP / VVIP / Suite',
            'khusus' => 'Isolasi & Khusus',
        ];
    }

    /**
     * Data bawaan tarif kamar & fasilitas rawat inap RSUD R.A.A. Tjokronegoro.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'section_label' => 'Tarif Kamar & Fasilitas',
            'section_title' => 'Tarif Kamar & Fasilitas Rawat Inap',
            'section_subtitle' => 'Rincian tarif kamar per hari, kapasitas ruang, jumlah tempat tidur, serta fasilitas masing-masing kelas perawatan di RSUD R.A.A. Tjokronegoro.',
            'effective_note' => 'Tarif kamar per hari di atas mengacu pada ketentuan RSUD R.A.A. Tjokronegoro Kabupaten Purworejo dan dapat menyesuaikan regulasi terbaru.',
            'rooms' => [
                [
                    'class_name' => 'KELAS III (KENARI)',
                    'category' => 'reguler',
                    'facilities' => 'Tempat Tidur, Bed Set Cabinet, AC, Kamar Mandi Dalam, Makan Penunggu Pasien',
                    'capacity' => '1 Kamar, kapasitas 4-6 orang',
                    'bed_count' => '22 TT',
                    'tariff_display' => 'Rp. 126.000',
                    'tariff_note' => '',
                ],
                [
                    'class_name' => 'KELAS II (GELATIK)',
                    'category' => 'reguler',
                    'facilities' => 'Tempat Tidur, Bed Set Cabinet, AC, Kamar Mandi Dalam',
                    'capacity' => '1 Kamar, kapasitas 2 orang',
                    'bed_count' => '24 TT',
                    'tariff_display' => 'Rp. 180.000',
                    'tariff_note' => '',
                ],
                [
                    'class_name' => 'KELAS I (JALAK)',
                    'category' => 'reguler',
                    'facilities' => 'Tempat Tidur, Bed Sofa, Bed Set Cabinet, AC, Lemari, Kamar Mandi Dalam, TV LED 32"',
                    'capacity' => '1 Kamar, kapasitas 1 orang',
                    'bed_count' => '10 TT',
                    'tariff_display' => 'Rp. 200.000',
                    'tariff_note' => '',
                ],
                [
                    'class_name' => 'KEBIDANAN (KASUARI KELAS I)',
                    'category' => 'kebidanan',
                    'facilities' => 'Tempat Tidur, Bed Sofa, Bed Set Cabinet, Kulkas, AC, Dispenser, Kamar Mandi',
                    'capacity' => '1 Kamar, kapasitas 1 orang',
                    'bed_count' => '1 TT',
                    'tariff_display' => 'Rp. 200.000',
                    'tariff_note' => '',
                ],
                [
                    'class_name' => 'KEBIDANAN (KASUARI KELAS II)',
                    'category' => 'kebidanan',
                    'facilities' => 'Tempat Tidur, Bed Set Cabinet, AC, Kamar Mandi',
                    'capacity' => '1 Kamar, kapasitas 2 orang',
                    'bed_count' => '2 TT',
                    'tariff_display' => 'Rp. 180.000',
                    'tariff_note' => '',
                ],
                [
                    'class_name' => 'KEBIDANAN (KASUARI KELAS III)',
                    'category' => 'kebidanan',
                    'facilities' => 'Tempat Tidur, Bed Set Cabinet, AC, Kamar Mandi Dalam, Makan Penunggu Pasien',
                    'capacity' => '1 Kamar, kapasitas 4-8 orang',
                    'bed_count' => '8 TT',
                    'tariff_display' => 'Rp. 126.000',
                    'tariff_note' => '',
                ],
                [
                    'class_name' => 'PERINATOLOGI (PERISTI)',
                    'category' => 'intensif',
                    'facilities' => 'Inkubator / Infant Warmer / Box Bayi',
                    'capacity' => '-',
                    'bed_count' => '6 TT',
                    'tariff_display' => 'Rp. 405.000',
                    'tariff_note' => '(non kelas)',
                ],
                [
                    'class_name' => 'PERINATOLOGI (NICU)',
                    'category' => 'intensif',
                    'facilities' => 'Inkubator / Infant Warmer',
                    'capacity' => '-',
                    'bed_count' => '2 TT',
                    'tariff_display' => 'Rp. 720.000',
                    'tariff_note' => '(non kelas)',
                ],
                [
                    'class_name' => 'ICU',
                    'category' => 'intensif',
                    'facilities' => 'Tempat Tidur, Bed Set Cabinet, AC',
                    'capacity' => '-',
                    'bed_count' => '6 TT & 2 TT (Isolasi)',
                    'tariff_display' => 'Rp. 720.000',
                    'tariff_note' => '(non kelas)',
                ],
                [
                    'class_name' => 'KELAS VIP (KOLIBRI)',
                    'category' => 'vip',
                    'facilities' => 'Tempat Tidur, Bed Sofa, Bed Set Cabinet, TV LED 32", AC, Kulkas, Dispenser, Lemari, Kamar Mandi Dalam, Welcome Drink, Paket Mandi',
                    'capacity' => '1 Kamar, kapasitas 1 orang',
                    'bed_count' => '16 TT',
                    'tariff_display' => 'Rp. 315.000',
                    'tariff_note' => '',
                ],
                [
                    'class_name' => 'KELAS VVIP (CENDERAWASIH)',
                    'category' => 'vip',
                    'facilities' => 'Tempat Tidur, Bed Sofa, Bed Set Cabinet, TV LED 40", AC, Kulkas, Dispenser, Kitchen Set, Microwave, Lemari, Kamar Mandi Dalam, Welcome Drink, Paket Mandi',
                    'capacity' => '1 Kamar, kapasitas 1 orang',
                    'bed_count' => '3 TT',
                    'tariff_display' => 'Rp. 450.000',
                    'tariff_note' => '',
                ],
                [
                    'class_name' => 'PRESIDENT SUITE (RAJAWALI)',
                    'category' => 'vip',
                    'facilities' => 'Tempat Tidur, Bed Sofa, Bed Set Cabinet, Ruang Meeting, Minibar, TV LED 55", AC, Kulkas, Dispenser, Kitchen Set, Microwave, Lemari, Kamar Mandi Dalam, Welcome Drink, Paket Mandi',
                    'capacity' => '1 Kamar, kapasitas 1 orang',
                    'bed_count' => '1 TT',
                    'tariff_display' => 'Rp. 1.500.000',
                    'tariff_note' => '',
                ],
                [
                    'class_name' => 'Perawatan Isolasi',
                    'category' => 'khusus',
                    'facilities' => 'Tempat Tidur, Bed Set Cabinet, AC, Kamar Mandi Dalam',
                    'capacity' => '1 Kamar, kapasitas 1 orang',
                    'bed_count' => '2 TT',
                    'tariff_display' => 'Rp. 225.000',
                    'tariff_note' => '(non kelas)',
                ],
                [
                    'class_name' => 'Bayi Rawat Gabung (Bayi dan Ibu Satu Kamar)',
                    'category' => 'khusus',
                    'facilities' => '-',
                    'capacity' => '-',
                    'bed_count' => '-',
                    'tariff_display' => '50% Tarif Kamar Rawat Inap Ibu',
                    'tariff_note' => '',
                ],
            ],
            'notes_title' => 'Catatan tarif kamar belum termasuk :',
            'notes' => [
                'Visit Dokter dan Pemeriksaan',
                'Pemeriksaan Penunjang',
                'Obat',
                'Bahan Habis Pakai',
                'Tindakan Keperawatan',
                'Pelayanan Gizi',
            ],
            'contact_title' => 'Butuh Informasi Lebih Lanjut Mengenai Tarif?',
            'contact_text' => 'Hubungi layanan informasi RSUD R.A.A. Tjokronegoro untuk bantuan terkait kelas perawatan, estimasi biaya, dan ketentuan penjaminan pasien.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function get(): array
    {
        $defaults = self::defaults();
        $raw = Setting::get(self::SETTING_KEY);

        if (! $raw) {
            return $defaults;
        }

        $decoded = json_decode((string) $raw, true);

        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function save(array $input): array
    {
        $current = self::get();
        $allowedCategories = array_keys(self::categories());

        $rooms = [];
        foreach (($input['rooms'] ?? []) as $room) {
            if (! is_array($room)) {
                continue;
            }

            $className = trim((string) ($room['class_name'] ?? ''));
            $facilities = trim((string) ($room['facilities'] ?? ''));
            $capacity = trim((string) ($room['capacity'] ?? ''));
            $bedCount = trim((string) ($room['bed_count'] ?? ''));
            $tariffDisplay = trim((string) ($room['tariff_display'] ?? ''));
            $tariffNote = trim((string) ($room['tariff_note'] ?? ''));
            $category = trim((string) ($room['category'] ?? 'reguler'));

            if (! in_array($category, $allowedCategories, true)) {
                $category = 'reguler';
            }

            if ($className === '' && $tariffDisplay === '') {
                continue;
            }

            $rooms[] = [
                'class_name' => $className,
                'category' => $category,
                'facilities' => $facilities !== '' ? $facilities : '-',
                'capacity' => $capacity !== '' ? $capacity : '-',
                'bed_count' => $bedCount !== '' ? $bedCount : '-',
                'tariff_display' => $tariffDisplay,
                'tariff_note' => $tariffNote,
            ];
        }

        $notes = [];
        foreach (($input['notes'] ?? []) as $note) {
            $text = trim((string) $note);
            if ($text !== '') {
                $notes[] = $text;
            }
        }

        $payload = [
            'section_label' => trim((string) ($input['section_label'] ?? $current['section_label'])),
            'section_title' => trim((string) ($input['section_title'] ?? $current['section_title'])),
            'section_subtitle' => trim((string) ($input['section_subtitle'] ?? $current['section_subtitle'])),
            'effective_note' => trim((string) ($input['effective_note'] ?? $current['effective_note'])),
            'rooms' => $rooms,
            'notes_title' => trim((string) ($input['notes_title'] ?? $current['notes_title'])),
            'notes' => $notes,
            'contact_title' => trim((string) ($input['contact_title'] ?? $current['contact_title'])),
            'contact_text' => trim((string) ($input['contact_text'] ?? $current['contact_text'])),
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $payload;
    }
}
